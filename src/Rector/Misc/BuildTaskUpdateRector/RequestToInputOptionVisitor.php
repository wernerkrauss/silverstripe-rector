<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\Misc\BuildTaskUpdateRector;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\ClosureUse;
use PhpParser\Node\Expr\BinaryOp;
use PhpParser\Node\Expr\BooleanNot;
use PhpParser\Node\Expr\Cast\Bool_;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\Ternary;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Do_;
use PhpParser\Node\Stmt\ElseIf_;
use PhpParser\Node\Stmt\Expression;
use PhpParser\Node\Stmt\If_;
use PhpParser\Node\Stmt\While_;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor;
use PhpParser\NodeVisitorAbstract;

class RequestToInputOptionVisitor extends NodeVisitorAbstract
{
    private const BOOLEAN_CONTEXT_ATTRIBUTE = 'silverstripe_rector_boolean_context';

    /**
     * Option name => true if every getVar() call for it is only used as a condition (a flag)
     *
     * @var array<string, bool>
     */
    private array $options = [];

    private string $inputVariableName;

    private string $outputVariableName;

    /**
     * Name of the old run() parameter ($request), which no longer exists in execute()
     */
    private ?string $requestVariableName;

    public function __construct(
        string $inputVariableName,
        string $outputVariableName,
        ?string $requestVariableName = null
    ) {
        $this->inputVariableName = $inputVariableName;
        $this->outputVariableName = $outputVariableName;
        $this->requestVariableName = $requestVariableName;
    }

    /**
     * Mark expressions that are only evaluated for their truthiness, so getVar() calls used there
     * can become VALUE_NONE flags while any other usage keeps its value (VALUE_OPTIONAL).
     */
    public function enterNode(Node $node)
    {
        $conditions = [];
        if ($node instanceof If_ || $node instanceof ElseIf_ || $node instanceof While_ || $node instanceof Do_) {
            $conditions[] = $node->cond;
        } elseif ($node instanceof Ternary && $node->if instanceof \PhpParser\Node\Expr) {
            // Only a full ternary uses its condition for truthiness alone: in the shorthand "$a ?: $b"
            // the condition is also the result, so its option has to keep taking a value
            $conditions[] = $node->cond;
        } elseif ($node instanceof BooleanNot || $node instanceof Bool_) {
            $conditions[] = $node->expr;
        } elseif ($node instanceof BinaryOp\BooleanAnd || $node instanceof BinaryOp\BooleanOr
            || $node instanceof BinaryOp\LogicalAnd || $node instanceof BinaryOp\LogicalOr
            || $node instanceof BinaryOp\LogicalXor
        ) {
            $conditions[] = $node->left;
            $conditions[] = $node->right;
        }

        foreach ($conditions as $condition) {
            $condition->setAttribute(self::BOOLEAN_CONTEXT_ATTRIBUTE, true);
        }

        return null;
    }

    public function leaveNode(Node $node)
    {
        // Closures are left after their body was rewritten: fix what they capture from run()/execute()
        if ($node instanceof Closure) {
            return $this->updateClosureUses($node);
        }

        // echo "something" -> $output->writeln('something')
        if ($node instanceof Node\Stmt\Echo_) {
            $value = null;
            if (count($node->exprs) === 1 && $node->exprs[0] instanceof String_) {
                $value = $node->exprs[0]->value;
                $value = str_replace(["\n", "<br>", "<br/>", "<br />"], '', $value);
            }

            if ($value !== null) {
                return new Expression(
                    new MethodCall(
                        new Variable($this->outputVariableName),
                        new Identifier('writeln'),
                        [new Arg(new String_($value))]
                    )
                );
            }
        }

        // $request->getVar('foo') -> $input->getOption('foo')
        if ($node instanceof MethodCall && $node->var instanceof Variable && $node->name instanceof Identifier
            && ($node->name->toString() === 'getVar' && count($node->args) >= 1
                && $node->args[0]->value instanceof String_)
        ) {
            $optionName = $node->args[0]->value->value;
            $isFlag = $node->getAttribute(self::BOOLEAN_CONTEXT_ATTRIBUTE) === true;
            $this->options[$optionName] = ($this->options[$optionName] ?? true) && $isFlag;
            return new MethodCall(
                new Variable($this->inputVariableName),
                new Identifier('getOption'),
                [$node->args[0]]
            );
        }

        return null;
    }

    /**
     * @return string[]
     */
    public function getOptions(): array
    {
        // PHP turns numeric string keys like '123' into integers: cast them back to option names
        return array_map(static fn ($optionName): string => (string) $optionName, array_keys($this->options));
    }

    /**
     * Whether the option is only ever used as a condition, i.e. a value-less flag like ?run=1
     */
    public function isFlagOption(string $optionName): bool
    {
        return $this->options[$optionName] ?? false;
    }

    /**
     * $request is no longer available in execute(), while $input and $output are only available in a closure
     * when captured: drop the old capture once the body no longer uses it and add the new variables it does use.
     */
    private function updateClosureUses(Closure $closure): ?Closure
    {
        $usedNames = $this->findUsedVariableNames($closure);
        $boundNames = [];
        foreach ($closure->params as $param) {
            if ($param->var instanceof Variable && is_string($param->var->name)) {
                $boundNames[] = $param->var->name;
            }
        }

        $uses = [];
        foreach ($closure->uses as $use) {
            $name = $use->var->name;
            if ($name === $this->requestVariableName && !in_array($name, $usedNames, true)) {
                continue;
            }

            $uses[] = $use;
            $boundNames[] = $name;
        }

        foreach ([$this->inputVariableName, $this->outputVariableName] as $name) {
            if (in_array($name, $usedNames, true) && !in_array($name, $boundNames, true)) {
                $uses[] = new ClosureUse(new Variable($name));
            }
        }

        if ($uses == $closure->uses) {
            return null;
        }

        $closure->uses = $uses;
        return $closure;
    }

    /**
     * Variables a closure takes from its enclosing scope: those in its own body and arrow functions in it
     * (which capture automatically), and the captures of nested closures, but not their bodies.
     *
     * @return string[]
     */
    private function findUsedVariableNames(Closure $closure): array
    {
        $names = [];
        $traverser = new NodeTraverser();
        $traverser->addVisitor(new class ($names) extends NodeVisitorAbstract {
            /** @var string[] */
            private array $names;

            /** @param string[] $names */
            public function __construct(array &$names)
            {
                $this->names = &$names;
            }

            /**
             * @return int|null
             */
            public function enterNode(Node $node)
            {
                if ($node instanceof Closure) {
                    foreach ($node->uses as $use) {
                        $this->names[] = (string) $use->var->name;
                    }

                    return NodeVisitor::DONT_TRAVERSE_CHILDREN;
                }

                if ($node instanceof Variable && is_string($node->name)) {
                    $this->names[] = $node->name;
                }

                return null;
            }
        });
        $traverser->traverse($closure->stmts);

        return array_values(array_unique($names));
    }
}
