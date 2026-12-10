<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\Forms;

use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;
use SilverStripe\Forms\FieldList;

/**
 * @see \Netwerkstatt\SilverstripeRector\Tests\Forms\FieldListStringNameFirstRector\FieldListStringNameFirstRectorTest
 */
final class FieldListStringNameFirstRector extends AbstractRector implements DocumentedRuleInterface
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Silverstripe 5.0: FieldList::insertAfter()/insertBefore() now take the field name (string) as the '
            . 'first argument and the field as the second, with an optional $appendIfMissing flag as the third. '
            . 'Calls with the old argument order are swapped; the anchor is recognised as a string literal or a '
            . 'string-typed expression.',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
$fields->insertAfter($myField, 'Title');
$fields->insertBefore($myField, 'Title', false);
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
$fields->insertAfter('Title', $myField);
$fields->insertBefore('Title', $myField, false);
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
        if (!$this->isName($node->name, 'insertAfter') && !$this->isName($node->name, 'insertBefore')) {
            return null;
        }

        if (!$this->isObjectType($node->var, new ObjectType(FieldList::class))) {
            return null;
        }

        if (count($node->args) < 2 || count($node->args) > 3) {
            return null;
        }

        // Named arguments refer to the old parameter names; swapping them would produce invalid calls.
        foreach ($node->args as $arg) {
            if ($arg->name !== null) {
                return null;
            }
        }

        [$first, $second] = $node->args;
        $firstType = $this->getType($first->value);
        $secondType = $this->getType($second->value);

        // Already uses the CMS 5 signature (string name first).
        if ($firstType->isString()->yes()) {
            return null;
        }

        // Old signature: field first, string name (literal or typed) second.
        if (!$secondType->isString()->yes()) {
            return null;
        }

        $node->args = array_merge([$second, $first], array_slice($node->args, 2));
        return $node;
    }
}
