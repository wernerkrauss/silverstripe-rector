<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\ORM;

use PhpParser\Node;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\ArrayItem;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Scalar\String_;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

/**
 * Since Silverstripe 5.0 sort() reads an array strictly as [column => direction].
 * The legacy list notation sort(['Title DESC']) therefore arrives as
 * [0 => 'Title DESC'] and throws "Invalid sort direction Title DESC" at runtime.
 *
 * @see \Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortLegacyArrayToMapRector\ListSortLegacyArrayToMapRectorTest
 */
final class ListSortLegacyArrayToMapRector extends AbstractRector implements DocumentedRuleInterface
{
    use SortCallTrait;

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Silverstripe 5.0: Convert legacy list-style sort() arrays to the column => direction map',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
$list->sort(['Title DESC']);
$list->sort(['Sort', 'Title DESC']);
$list->sort(['Title' => 'DESC', 'Created ASC']);
// Raw SQL and dynamic values cannot be converted losslessly and are left unchanged
$list->sort(['Score + Bonus DESC']);
$list->sort([$sortField]);
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
$list->sort(['Title' => 'DESC']);
$list->sort(['Sort' => 'ASC', 'Title' => 'DESC']);
$list->sort(['Title' => 'DESC', 'Created' => 'ASC']);
// Raw SQL and dynamic values cannot be converted losslessly and are left unchanged
$list->sort(['Score + Bonus DESC']);
$list->sort([$sortField]);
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
        if (!$this->isName($node->name, 'sort')) {
            return null;
        }

        if (!$this->isObjectType($node->var, new ObjectType(\SilverStripe\ORM\DataList::class)) &&
            !$this->isObjectType($node->var, new ObjectType('SilverStripe\ORM\ArrayList'))
        ) {
            return null;
        }

        if (!$this->hasPlainArgs($node)) {
            return null;
        }

        $args = $node->getArgs();
        if (count($args) !== 1 || !$args[0]->value instanceof Array_) {
            return null;
        }

        $items = [];
        $changed = false;

        foreach ($args[0]->value->items as $item) {
            if (!$item instanceof ArrayItem || $item->unpack || $item->byRef) {
                return null;
            }

            // Keyed entry (e.g. 'Title' => 'DESC'): already the map form
            if ($item->key instanceof Node\Expr) {
                $items[] = $item;
                continue;
            }

            // Unkeyed entry: only a literal "Column [DIRECTION]" string can be rewritten
            if (!$item->value instanceof String_) {
                return null;
            }

            $parsed = $this->parseSortStringToItems($item->value->value);
            if ($parsed === null) {
                return null;
            }

            array_push($items, ...$parsed);
            $changed = true;
        }

        if (!$changed) {
            return null;
        }

        $node->args = [$this->nodeFactory->createArg(new Array_($items))];

        return $node;
    }
}
