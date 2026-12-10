<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\Misc;

use PhpParser\Node;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Identifier;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class RenameFieldListMethodsWithoutArrayParamRector extends AbstractRector implements DocumentedRuleInterface
{
    private const METHOD_MAP = [
        'addFieldsToTab' => 'addFieldToTab',
        'removeFieldsFromTab' => 'removeFieldFromTab',
    ];

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Silverstripe 5.3: Renames FieldList plural methods to singular if the fields argument is not an array',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
$fields->addFieldsToTab('Root.Main', $myfield);
$fields->removeFieldsFromTab('Root.Main', $myfield);
CODE_SAMPLE,
                    <<<'CODE_SAMPLE'
$fields->addFieldToTab('Root.Main', $myfield);
$fields->removeFieldFromTab('Root.Main', $myfield);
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
        return [MethodCall::class, NullsafeMethodCall::class];
    }

    /**
     * @param MethodCall|NullsafeMethodCall $node
     */
    public function refactor(Node $node): ?Node
    {
        $methodName = $this->getName($node->name);
        if ($methodName === null || ! isset(self::METHOD_MAP[$methodName])) {
            return null;
        }

        if (!$this->isObjectType($node->var, new ObjectType(\SilverStripe\Forms\FieldList::class))) {
            return null;
        }

        // Source methods accept ($tabName, $fields, $insertBefore = null)
        if (count($node->args) < 2 || count($node->args) > 3) {
            return null;
        }

        // Resolve the fields argument by name, so named calls are not misread positionally
        $fieldsArg = $this->getArgByName($node->args, 'fields') ?? $node->args[1];
        $fieldsValue = $fieldsArg->value;

        // If the fields argument is an array literal, keep the plural method name
        if ($fieldsValue instanceof Array_) {
            return null;
        }

        // Only rewrite when we can prove a single value: anything that is or may be
        // iterable (arrays, iterables, mixed, array unions) stays unchanged
        if (! $this->getType($fieldsValue)->isIterable()->no()) {
            return null;
        }

        // Change method name to singular version; the singular parameter is $field
        $node->name = new Identifier(self::METHOD_MAP[$methodName]);
        foreach ($node->args as $arg) {
            if ($arg->name !== null && $arg->name->toString() === 'fields') {
                $arg->name = new Identifier('field');
            }
        }

        return $node;
    }

    /**
     * @param array<\PhpParser\Node\Arg> $args
     */
    private function getArgByName(array $args, string $name): ?\PhpParser\Node\Arg
    {
        foreach ($args as $arg) {
            if ($arg->name !== null && $arg->name->toString() === $name) {
                return $arg;
            }
        }

        return null;
    }
}
