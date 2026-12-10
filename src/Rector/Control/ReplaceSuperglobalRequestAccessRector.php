<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\Control;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\ArrayDimFetch;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\AssignOp;
use PhpParser\Node\Expr\AssignRef;
use PhpParser\Node\Expr\ArrowFunction;
use PhpParser\Node\Expr\BinaryOp\NotIdentical;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\Isset_;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\PostInc;
use PhpParser\Node\Expr\PreInc;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\FunctionLike;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Function_;
use PhpParser\Node\Stmt\Unset_;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Type\ObjectType;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\CodeSample\ConfiguredCodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;
use SilverStripe\Control\HTTPRequest;
use SilverStripe\Control\RequestHandler;
use SilverStripe\Core\Extension;

/**
 * @see \Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRector\ReplaceSuperglobalRequestAccessRectorTest
 * @see \Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRectorWithCurrFallback\ReplaceSuperglobalRequestAccessRectorWithCurrFallbackTest
 */
final class ReplaceSuperglobalRequestAccessRector extends AbstractRector implements
    ConfigurableRectorInterface,
    DocumentedRuleInterface
{
    public const USE_CONTROLLER_CURR_FALLBACK = 'use_controller_curr_fallback';

    /**
     * Node attributes that mark a superglobal fetch as being written to or otherwise mutated.
     */
    private const MUTATING_ATTRIBUTES = [
        AttributeKey::IS_BEING_ASSIGNED,
        AttributeKey::IS_ASSIGN_OP_VAR,
        AttributeKey::IS_ASSIGN_REF_EXPR,
        AttributeKey::IS_UNSET_VAR,
        AttributeKey::IS_INCREMENT_OR_DECREMENT,
        AttributeKey::IS_USED_AS_ARG_BY_REF_VALUE,
    ];

    private BetterNodeFinder $betterNodeFinder;

    /**
     * Function-like nodes are entered before their descendants, so the innermost enclosing
     * callable of an access can be resolved from this stack (Rector 2.x has no parent links).
     *
     * @var array<int, FunctionLike>
     */
    private array $functionLikeStack = [];

    public function __construct(BetterNodeFinder $betterNodeFinder)
    {
        $this->betterNodeFinder = $betterNodeFinder;
    }

    /**
     * @param array<string, mixed> $configuration
     */
    public function configure(array $configuration): void
    {
        // The option is kept for backwards compatibility and stays default-off. No
        // Controller::curr() fallback is emitted anymore: curr() raises a warning in
        // SS4/SS5 when no controller is active, has_curr() was removed in SS6 and the
        // nullsafe operator is not available on PHP 7.4, so there is no fallback that is
        // valid for SS4, SS5 and SS6 at the same time. Accesses without an established
        // request context are therefore always left unchanged.
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Silverstripe 4.0: Replace $_GET and $_POST superglobal access with HTTPRequest::getVar()/postVar()',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
use SilverStripe\Control\Controller;

class MyController extends Controller
{
    public function index()
    {
        $foo = $_GET['foo'];
        $bar = $_POST['bar'];
    }
}
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
use SilverStripe\Control\Controller;

class MyController extends Controller
{
    public function index()
    {
        $foo = $this->getRequest()->getVar('foo');
        $bar = $this->getRequest()->postVar('bar');
    }
}
CODE_SAMPLE
                ),
                new ConfiguredCodeSample(
                    <<<'CODE_SAMPLE'
class SomeService
{
    public function handle()
    {
        return $_GET['foo'];
    }
}
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
class SomeService
{
    public function handle()
    {
        // Left unchanged: no Controller::curr() fallback is valid for SS4, SS5 and SS6
        return $_GET['foo'];
    }
}
CODE_SAMPLE
                    ,
                    [self::USE_CONTROLLER_CURR_FALLBACK => true]
                ),
            ]
        );
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [
            ArrayDimFetch::class,
            Isset_::class,
            ClassMethod::class,
            Closure::class,
            ArrowFunction::class,
            Function_::class,
        ];
    }

    /**
     * @param ArrayDimFetch|Isset_|FunctionLike $node
     */
    public function refactor(Node $node): ?Node
    {
        if ($node instanceof FunctionLike) {
            $this->functionLikeStack[] = $node;
            return null;
        }

        if ($node instanceof Isset_) {
            return $this->refactorIsset($node);
        }

        if ($node->getAttribute(AttributeKey::IS_ISSET_VAR, false) === true) {
            // handled as a whole by refactorIsset() to keep isset() a valid expression
            return null;
        }

        $fetch = $this->matchSuperglobalFetch($node);
        if ($fetch === null) {
            return null;
        }

        [$variableName, $dim] = $fetch;

        if ($this->isMutatingContext($node)) {
            return null;
        }

        $scope = $this->getScope($node);
        if ($scope instanceof Scope
            && $this->hasSuperglobalWriteInScope($node, $scope, $variableName, $dim->value)
        ) {
            return null;
        }

        $receiver = $this->resolveRequestReceiver($node, $scope);
        if (!$receiver instanceof Expr) {
            return null;
        }

        return new MethodCall($receiver, $this->getMethodName($variableName), [new Arg($dim)]);
    }

    private function refactorIsset(Isset_ $node): ?Node
    {
        if (count($node->vars) !== 1) {
            // leave multiple operands unchanged to preserve evaluation order
            return null;
        }

        $var = $node->vars[0];
        if (!$var instanceof ArrayDimFetch) {
            return null;
        }

        $fetch = $this->matchSuperglobalFetch($var);
        if ($fetch === null) {
            return null;
        }

        [$variableName, $dim] = $fetch;

        $scope = $this->getScope($var);
        if ($scope instanceof Scope
            && $this->hasSuperglobalWriteInScope($var, $scope, $variableName, $dim->value)
        ) {
            return null;
        }

        $receiver = $this->resolveRequestReceiver($var, $scope);
        if (!$receiver instanceof Expr) {
            return null;
        }

        $fetchCall = new MethodCall($receiver, $this->getMethodName($variableName), [new Arg($dim)]);

        return new NotIdentical($fetchCall, $this->nodeFactory->createNull());
    }

    private function getScope(Node $node): ?Scope
    {
        $scope = $node->getAttribute(AttributeKey::SCOPE);
        return $scope instanceof Scope ? $scope : null;
    }

    /**
     * @return array{string, String_}|null [superglobal name, key]
     */
    private function matchSuperglobalFetch(ArrayDimFetch $node): ?array
    {
        if (!$node->var instanceof Variable) {
            return null;
        }

        $variableName = $this->getName($node->var);
        if ($variableName !== '_GET' && $variableName !== '_POST') {
            return null;
        }

        if (!$node->dim instanceof String_) {
            return null;
        }

        return [$variableName, $node->dim];
    }

    private function getMethodName(string $variableName): string
    {
        return $variableName === '_GET' ? 'getVar' : 'postVar';
    }

    private function isMutatingContext(ArrayDimFetch $node): bool
    {
        foreach (self::MUTATING_ATTRIBUTES as $attribute) {
            if ($node->getAttribute($attribute, false) === true) {
                return true;
            }
        }

        return false;
    }

    /**
     * A write to the same superglobal key in the same callable would make a rewritten read
     * point at different data, so the original superglobal operations are kept together.
     */
    private function hasSuperglobalWriteInScope(Node $node, Scope $scope, string $variableName, string $key): bool
    {
        $functionLike = $this->findEnclosingFunctionLike($node);
        if (!$functionLike instanceof Node) {
            return false;
        }

        $writeTypes = [Assign::class, AssignOp::class, AssignRef::class, PreInc::class, PostInc::class, Unset_::class];
        foreach ($writeTypes as $writeType) {
            foreach ($this->betterNodeFinder->findInstanceOf($functionLike, $writeType) as $writeNode) {
                $targets = [];
                if ($writeNode instanceof Unset_) {
                    $targets = $writeNode->vars;
                } elseif (isset($writeNode->var) && $writeNode->var instanceof Expr) {
                    $targets = [$writeNode->var];
                }

                foreach ($targets as $target) {
                    if (!$target instanceof ArrayDimFetch) {
                        continue;
                    }

                    $fetch = $this->matchSuperglobalFetch($target);
                    if ($fetch !== null && $fetch[0] === $variableName && $fetch[1]->value === $key) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    /**
     * The innermost function-like entered before the given node that contains it.
     */
    private function findEnclosingFunctionLike(Node $node): ?FunctionLike
    {
        for ($index = count($this->functionLikeStack) - 1; $index >= 0; $index--) {
            $functionLike = $this->functionLikeStack[$index];
            $found = $this->betterNodeFinder->findFirst(
                $functionLike,
                static fn (Node $subNode): bool => $subNode === $node
            );
            if ($found instanceof Node) {
                return $functionLike;
            }
        }

        return null;
    }

    /**
     * Whether the access happens in a scope with a bound $this instance, accounting for the
     * scope of the innermost callable: static methods, static closures and static arrow
     * functions have no bound $this.
     */
    private function hasBoundThis(Node $node, Scope $scope): bool
    {
        $functionLike = $this->findEnclosingFunctionLike($node);

        if ($functionLike instanceof ClassMethod) {
            return !$functionLike->isStatic();
        }

        if ($functionLike instanceof Closure || $functionLike instanceof ArrowFunction) {
            if ($functionLike->static) {
                return false;
            }

            // a non-static closure inherits the $this binding of its enclosing scope
            return $this->enclosingMethodIsNonStatic($scope);
        }

        return false;
    }

    private function enclosingMethodIsNonStatic(Scope $scope): bool
    {
        $current = $scope;
        while ($current instanceof Scope) {
            if ($current->isInAnonymousFunction()) {
                $current = $current->getParentScope();
                continue;
            }

            $functionName = $current->getFunctionName();
            $classReflection = $current->getClassReflection();
            if ($classReflection instanceof ClassReflection && $functionName !== null && $classReflection->hasMethod($functionName)) {
                return !$classReflection->getMethod($functionName, $current)->isStatic();
            }

            if ($functionName !== null) {
                // plain function, no $this available
                return false;
            }

            $current = $current->getParentScope();
        }

        return false;
    }

    private function resolveRequestReceiver(ArrayDimFetch $node, ?Scope $scope): ?Expr
    {
        if (!$scope instanceof Scope) {
            return null;
        }

        $classReflection = $scope->getClassReflection();
        if (!$classReflection instanceof ClassReflection) {
            return null;
        }

        if ($classReflection->getName() === RequestHandler::class
            || $classReflection->isSubclassOf(RequestHandler::class)
        ) {
            if (!$this->hasBoundThis($node, $scope)) {
                return null;
            }

            return $this->resolveRequestHandlerReceiver($node, $scope, $classReflection);
        }

        if ($classReflection->isSubclassOf(Extension::class)
            && $this->ownerIsRequestHandler($classReflection, $scope)
            && $this->hasBoundThis($node, $scope)
        ) {
            return new MethodCall(new MethodCall(new Variable('this'), 'getOwner'), 'getRequest');
        }

        // Without an established request context the superglobal access is left unchanged:
        // no Controller::curr() fallback is valid for SS4, SS5 and SS6 at the same time.
        return null;
    }

    private function resolveRequestHandlerReceiver(
        ArrayDimFetch $node,
        Scope $scope,
        ClassReflection $classReflection
    ): ?Expr {
        $functionName = $scope->getFunctionName();

        if ($functionName !== null && strtolower($functionName) === 'getrequest') {
            // rewriting here would recurse through the same getRequest() override
            return null;
        }

        if ($functionName !== null && strtolower($functionName) === 'handlerequest') {
            return $this->resolveHandleRequestReceiver($scope, $classReflection);
        }

        return new MethodCall(new Variable('this'), 'getRequest');
    }

    /**
     * Inside handleRequest() the handler starts with a NullHTTPRequest and the incoming
     * request is only installed by the parent implementation, so the proven $request
     * parameter is used as the receiver. If it cannot be established, the access is
     * left unchanged.
     */
    private function resolveHandleRequestReceiver(Scope $scope, ClassReflection $classReflection): ?Expr
    {
        $functionName = $scope->getFunctionName();
        if ($functionName === null || !$classReflection->hasMethod($functionName)) {
            return null;
        }

        $methodReflection = $classReflection->getMethod($functionName, $scope);
        foreach ($methodReflection->getVariants() as $variant) {
            foreach ($variant->getParameters() as $parameter) {
                if ((new ObjectType(HTTPRequest::class))->isSuperTypeOf($parameter->getType())->yes()) {
                    return new Variable($parameter->getName());
                }
            }
        }

        return null;
    }

    /**
     * Every possible owner type must be a RequestHandler; union or nullable owner types
     * (e.g. Controller|DataObject or Controller|null) are ambiguous and skipped.
     */
    private function ownerIsRequestHandler(ClassReflection $classReflection, Scope $scope): bool
    {
        if (!$classReflection->hasProperty('owner')) {
            return false;
        }

        $ownerType = $classReflection->getProperty('owner', $scope)->getReadableType();

        return (new ObjectType(RequestHandler::class))->isSuperTypeOf($ownerType)->yes();
    }
}
