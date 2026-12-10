<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\Versioned;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;
use SilverStripe\ORM\DataObject;

/**
 * @see \Netwerkstatt\SilverstripeRector\Tests\Versioned\VersionedPublishMethodsRector\VersionedPublishMethodsRectorTest
 */
final class VersionedPublishMethodsRector extends AbstractRector implements DocumentedRuleInterface
{
    /**
     * Parameter names of the deprecated Versioned::publish() signature.
     */
    private const PUBLISH_PARAM_NAMES = ['fromStage', 'toStage', 'createNewVersion'];

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Silverstripe 5.0: On versioned DataObjects, publish() becomes copyVersionToStage() and doPublish() '
            . 'becomes publishRecursive(). The target API lives on the extension owner, so calls on a Versioned '
            . 'extension instance itself are left unchanged. A literal createNewVersion argument is dropped because '
            . 'copyVersionToStage() has no such parameter in CMS 5; arguments with side effects block the rewrite.',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
$article->publish('Stage', 'Live');
$article->doPublish();
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
$article->copyVersionToStage('Stage', 'Live');
$article->publishRecursive();
CODE_SAMPLE
                ),
            ]
        );
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [MethodCall::class];
    }

    /**
     * @param MethodCall $node
     */
    public function refactor(Node $node): ?Node
    {
        $methodName = $this->getName($node->name);
        if ($methodName !== 'publish' && $methodName !== 'doPublish') {
            return null;
        }

        // publishRecursive()/copyVersionToStage() are established on the extension owner (DataObject).
        // On a direct Versioned instance the old methods delegate to $this->owner, so renaming there
        // would call methods that no longer exist on the extension in CMS 5.
        if (!$this->isObjectType($node->var, new ObjectType(DataObject::class))) {
            return null;
        }

        if ($methodName === 'doPublish') {
            if (count($node->args) !== 0) {
                return null;
            }

            $node->name = new Identifier('publishRecursive');
            return $node;
        }

        $args = $this->resolvePublishArgs($node->args);
        if ($args === null) {
            return null;
        }

        $node->name = new Identifier('copyVersionToStage');
        $node->args = [
            new Arg($args['fromStage']->value),
            new Arg($args['toStage']->value),
        ];
        return $node;
    }

    /**
     * @param Arg[] $args
     * @return array<string, Arg>|null
     */
    private function resolvePublishArgs(array $args): ?array
    {
        if (count($args) < 2 || count($args) > 3) {
            return null;
        }

        $resolved = [];
        $positionalIndex = 0;
        foreach ($args as $arg) {
            if ($arg->name !== null) {
                $name = $arg->name->toString();
                if (!in_array($name, self::PUBLISH_PARAM_NAMES, true) || isset($resolved[$name])) {
                    return null;
                }
                $resolved[$name] = $arg;
                continue;
            }

            $resolved[self::PUBLISH_PARAM_NAMES[$positionalIndex]] = $arg;
            $positionalIndex++;
        }

        if (!isset($resolved['fromStage'], $resolved['toStage'])) {
            return null;
        }

        // The old wrapper ignored $createNewVersion, so a literal can be omitted. If the expression has
        // side effects, dropping it would change behaviour and the rewrite is skipped entirely.
        if (isset($resolved['createNewVersion']) && !$this->isLiteral($resolved['createNewVersion']->value)) {
            return null;
        }

        return $resolved;
    }

    private function isLiteral(Expr $expr): bool
    {
        if ($expr instanceof Scalar || $expr instanceof Expr\ConstFetch || $expr instanceof Expr\Array_) {
            return true;
        }

        if ($expr instanceof Expr\UnaryMinus || $expr instanceof Expr\BooleanNot) {
            return $this->isLiteral($expr->expr);
        }

        return false;
    }
}
