<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\Misc;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\ComplexType;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\ArrowFunction;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\FunctionLike;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\NullableType;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Function_;
use PhpParser\Node\Stmt\Return_;
use PhpParser\Node\UnionType;
use PhpParser\NodeVisitor;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

/**
 * Silverstripe 6.0: SSViewer::fromString() and SSViewer::hasTemplate() are replaced by SSTemplateEngine.
 *
 * These are not plain renames: their replacements on SSTemplateEngine are instance methods, and renderString()
 * additionally needs a ViewLayerData model. SSTemplateEngine and ViewLayerData only exist from 6.0 on
 * (silverstripe/template-engine), so this rule belongs to the 6.0 set, not to 5.4 where the old methods were
 * deprecated.
 *
 * @see \Netwerkstatt\SilverstripeRector\Tests\Misc\SSViewerToTemplateEngineRector\SSViewerToTemplateEngineRectorTest
 */
final class SSViewerToTemplateEngineRector extends AbstractRector implements DocumentedRuleInterface
{
    private const SSVIEWER = 'SilverStripe\\View\\SSViewer';

    private const TEMPLATE_ENGINE = 'SilverStripe\\TemplateEngine\\SSTemplateEngine';

    private const VIEW_LAYER_DATA = 'SilverStripe\\View\\ViewLayerData';

    private const DB_FIELD = 'SilverStripe\\ORM\\FieldType\\DBField';

    /**
     * Receivers whose renderWith() is Silverstripe's own: ViewableData in 5.x, renamed to ModelData in 6.0.
     *
     * @var string[]
     */
    private const MODEL_CLASSES = [
        \SilverStripe\View\ViewableData::class,
        'SilverStripe\\Model\\ModelData',
    ];

    /**
     * Classes whose renderWith() implementation renders an SSViewer argument as ModelData::renderWith() does.
     * Controller::renderWith() (6.0) only adds the controller's template engine for non-SSViewer arguments.
     * Any other declaring class (e.g. DBGenerated, or a project override) may do something else entirely.
     *
     * @var string[]
     */
    private const RENDER_WITH_IMPLEMENTATIONS = [
        \SilverStripe\View\ViewableData::class,
        'SilverStripe\\Model\\ModelData',
        \SilverStripe\Control\Controller::class,
    ];

    /**
     * Set on a renderWith() call that is returned from a function whose return type does not accept a string
     */
    private const WRAP_IN_HTML_FIELD = 'silverstripe_rector_wrap_in_html_field';

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Silverstripe 6.0: Replace SSViewer::fromString() in renderWith() and SSViewer::hasTemplate() '
            . 'with SSTemplateEngine instance calls.',
            [
                new CodeSample(
                    '$html = $record->renderWith(SilverStripe\\View\\SSViewer::fromString($template));',
                    '$html = SilverStripe\\TemplateEngine\\SSTemplateEngine::create()->renderString($template, '
                    . 'SilverStripe\\View\\ViewLayerData::create($record));'
                ),
                new CodeSample(
                    'SilverStripe\\View\\SSViewer::hasTemplate($templates);',
                    'SilverStripe\\TemplateEngine\\SSTemplateEngine::create()->hasTemplate($templates);'
                ),
            ]
        );
    }

    /** @return array<class-string<Node>> */
    public function getNodeTypes(): array
    {
        return [
            ClassMethod::class,
            Function_::class,
            Closure::class,
            ArrowFunction::class,
            MethodCall::class,
            StaticCall::class,
        ];
    }

    public function refactor(Node $node): ?Node
    {
        if ($node instanceof FunctionLike) {
            // Function-likes are entered before the calls inside them: only mark returned calls here
            $this->markReturnedRenderWithCalls($node);
            return null;
        }

        if ($node instanceof MethodCall) {
            return $this->refactorRenderWithFromString($node);
        }

        if ($node instanceof StaticCall && $this->isStaticCallTo($node, self::SSVIEWER, 'hasTemplate')) {
            return $this->refactorHasTemplate($node);
        }

        return null;
    }

    /**
     * $record->renderWith(SSViewer::fromString($template))
     * -> SSTemplateEngine::create()->renderString($template, ViewLayerData::create($record))
     *
     * Only the plain single-argument forms are rewritten. Anything else (a second renderWith() argument,
     * the $cacheTemplate argument of fromString(), or fromString() used outside renderWith()) is left
     * untouched, so it surfaces as an undefined-method error instead of being rewritten into a call
     * that cannot work. The same goes for renderWith() on anything but a Silverstripe model whose
     * renderWith() is the framework's own: an override may do something else with the viewer.
     *
     * In 5.4, renderWith(SSViewer::fromString()) returned a plain string (SSViewer_FromString::process() does not
     * wrap its output), which is what renderString() returns. Only where the call is returned from a function
     * whose declared return type does not accept a string, the result is wrapped in a DBHTMLText like
     * SSViewer::process() does.
     */
    private function refactorRenderWithFromString(MethodCall $methodCall): ?Node
    {
        if (!$this->isName($methodCall->name, 'renderWith') || count($methodCall->args) !== 1) {
            return null;
        }

        $templateArg = $methodCall->args[0];
        if (!$templateArg instanceof Arg || $templateArg->unpack || !$templateArg->value instanceof StaticCall) {
            return null;
        }

        $fromString = $templateArg->value;
        if (!$this->isStaticCallTo($fromString, self::SSVIEWER, 'fromString') || count($fromString->args) !== 1) {
            return null;
        }

        // fromString($content) or fromString(content: $content); the value moves to renderString()'s $template
        $contentArg = $fromString->args[0];
        if (!$contentArg instanceof Arg || $contentArg->unpack
            || ($contentArg->name instanceof Identifier && !$this->isName($contentArg->name, 'content'))
        ) {
            return null;
        }

        if (!$this->isSupportedRenderWithReceiver($methodCall->var)) {
            return null;
        }

        // Positional arguments only: renderString(string $template, ViewLayerData $model, ...)
        $renderString = new MethodCall(
            new StaticCall(new FullyQualified(self::TEMPLATE_ENGINE), 'create'),
            'renderString',
            [
                new Arg($contentArg->value),
                new Arg(new StaticCall(
                    new FullyQualified(self::VIEW_LAYER_DATA),
                    'create',
                    [new Arg($methodCall->var)]
                )),
            ]
        );

        if ($methodCall->getAttribute(self::WRAP_IN_HTML_FIELD) !== true) {
            return $renderString;
        }

        // Same wrapper as SSViewer::process(): DBField::create_field('HTMLFragment', $output) is a DBHTMLText
        return new StaticCall(
            new FullyQualified(self::DB_FIELD),
            'create_field',
            [new Arg(new String_('HTMLFragment')), new Arg($renderString)]
        );
    }

    /**
     * SSViewer::hasTemplate() was static, SSTemplateEngine::hasTemplate() is an instance method.
     * Its parameter was renamed from $templates to $templateCandidates.
     */
    private function refactorHasTemplate(StaticCall $staticCall): Node
    {
        $args = $staticCall->args;
        foreach ($args as $arg) {
            if ($arg instanceof Arg && $arg->name instanceof Identifier && $this->isName($arg->name, 'templates')) {
                $arg->name = new Identifier('templateCandidates');
            }
        }

        return new MethodCall(
            new StaticCall(new FullyQualified(self::TEMPLATE_ENGINE), 'create'),
            'hasTemplate',
            $args
        );
    }

    private function isStaticCallTo(StaticCall $staticCall, string $class, string $method): bool
    {
        return $this->isName($staticCall->class, $class) && $this->isName($staticCall->name, $method);
    }

    private function isSupportedRenderWithReceiver(Expr $receiver): bool
    {
        $isModel = false;
        foreach (self::MODEL_CLASSES as $modelClass) {
            if ($this->isObjectType($receiver, new ObjectType($modelClass))) {
                $isModel = true;
                break;
            }
        }

        if (!$isModel) {
            return false;
        }

        // Skip receivers whose class (or a parent below the framework) declares its own renderWith()
        foreach ($this->getType($receiver)->getObjectClassReflections() as $classReflection) {
            if (!$classReflection->hasNativeMethod('renderWith')) {
                continue;
            }

            $declaringClass = $classReflection->getNativeMethod('renderWith')->getDeclaringClass()->getName();
            if (!in_array($declaringClass, self::RENDER_WITH_IMPLEMENTATIONS, true)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Mark renderWith() calls that are returned directly from this function-like, when its declared return type
     * would not accept the plain string that renderString() returns (e.g. ": DBHTMLText").
     */
    private function markReturnedRenderWithCalls(FunctionLike $functionLike): void
    {
        $returnType = $functionLike->getReturnType();
        if ($returnType === null || $this->acceptsString($returnType)) {
            return;
        }

        if ($functionLike instanceof ArrowFunction) {
            $this->markIfRenderWith($functionLike->expr);
            return;
        }

        $this->traverseNodesWithCallable((array) $functionLike->getStmts(), function (Node $node): ?int {
            // Returns in nested scopes belong to another function
            if ($node instanceof FunctionLike || $node instanceof Class_) {
                return NodeVisitor::DONT_TRAVERSE_CHILDREN;
            }

            if ($node instanceof Return_ && $node->expr instanceof Expr) {
                $this->markIfRenderWith($node->expr);
            }

            return null;
        });
    }

    private function markIfRenderWith(Expr $expr): void
    {
        if ($expr instanceof MethodCall && $this->isName($expr->name, 'renderWith')) {
            $expr->setAttribute(self::WRAP_IN_HTML_FIELD, true);
        }
    }

    /**
     * @param Identifier|Name|ComplexType $type
     */
    private function acceptsString(Node $type): bool
    {
        if ($type instanceof NullableType) {
            return $this->acceptsString($type->type);
        }

        if ($type instanceof UnionType) {
            foreach ($type->types as $subType) {
                if ($this->acceptsString($subType)) {
                    return true;
                }
            }

            return false;
        }

        return $type instanceof Identifier && in_array($type->toLowerString(), ['string', 'mixed'], true);
    }
}
