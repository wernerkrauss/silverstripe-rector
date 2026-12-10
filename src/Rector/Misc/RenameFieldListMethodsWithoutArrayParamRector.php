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
            'Silverstripe 5.3: Renames FieldList plural methods to singular if second argument is not an array',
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

        // We need exactly 2 args: ($tabName, $fieldOrFields)
        if (count($node->args) !== 2) {
            return null;
        }

        // If the second argument is an array, keep plural method name
        $secondArgValue = $node->args[1]->value;
        if ($secondArgValue instanceof Array_) {
            return null;
        }

        // Also skip variables or expressions that resolve to an array
        if ($this->getType($secondArgValue)->isArray()->yes()) {
            return null;
        }

        // Change method name to singular version
        $node->name = new Identifier(self::METHOD_MAP[$methodName]);
        return $node;
    }
}
