<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\ORM;

use PhpParser\Node;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\ArrayItem;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Scalar\String_;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

/**
 * @see \Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\ListSortToArrayRectorTest
 */
class ListSortToArrayRector extends AbstractRector implements DocumentedRuleInterface
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Code Style: Translates Silverstripe ORM sort() calls from string notation to array notation.',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
$list->sort('Title', 'DESC');
$list->sort('Title');
$list->sort('Title ASC, Created DESC');
$list->sort(['Title DESC']);
// Dynamic values cannot be resolved statically and are left unchanged - check them manually
$list->sort([$sortField]);
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
$list->sort(['Title' => 'DESC']);
$list->sort(['Title' => 'ASC']);
$list->sort(['Title' => 'ASC', 'Created' => 'DESC']);
$list->sort(['Title' => 'DESC']);
// Dynamic values cannot be resolved statically and are left unchanged - check them manually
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

        if (!$this->isObjectType($node->var, new \PHPStan\Type\ObjectType(\SilverStripe\ORM\DataList::class)) &&
            !$this->isObjectType($node->var, new \PHPStan\Type\ObjectType('SilverStripe\ORM\ArrayList'))
        ) {
            return null;
        }

        $argsCount = count($node->args);
        if ($argsCount === 0 || $argsCount > 2) {
            return null;
        }

        $arg0 = $node->args[0]->value;

        if ($arg0 instanceof Array_) {
            return $this->refactorArrayArg($node, $arg0);
        }

        if ($argsCount === 2) {
            $arg1 = $node->args[1]->value;
            $array = new Array_([
                new ArrayItem($arg1, $arg0)
            ]);
            $node->args = [$this->nodeFactory->createArg($array)];
            return $node;
        }

        // argsCount === 1
        if (!$arg0 instanceof String_) {
            return null;
        }

        $items = $this->parseSortStringToItems($arg0->value);
        if ($items === null || $items === []) {
            return null;
        }

        $node->args = [$this->nodeFactory->createArg(new Array_($items))];

        return $node;
    }

    /**
     * Normalise the legacy list-style array notation — e.g. sort(['Title DESC'])
     * or sort(['Title', 'Created DESC']) — into the column => direction map
     * notation sort(['Title' => 'DESC', 'Created' => 'DESC']).
     *
     * Silverstripe 5+ reads a list-style array as [column => direction], so
     * ['Title DESC'] becomes [0 => 'Title DESC'] and throws "Invalid sort
     * direction Title DESC" at runtime. An array that is already a map is left
     * untouched, and any entry that cannot be rewritten statically (a non-string
     * value, or a raw SQL expression) makes the whole call bail out so no
     * half-converted array is produced.
     */
    private function refactorArrayArg(MethodCall $node, Array_ $array): ?MethodCall
    {
        $items = [];
        $changed = false;

        foreach ($array->items as $item) {
            if (!$item instanceof ArrayItem) {
                return null;
            }

            // Keyed entry (e.g. 'Title' => 'DESC'): already the correct map form.
            if ($item->key instanceof \PhpParser\Node\Expr) {
                $items[] = $item;
                continue;
            }

            // Unkeyed entry: only a plain "Column DIRECTION" string can be rewritten.
            if (!$item->value instanceof String_) {
                return null;
            }

            $parsed = $this->parseSortStringToItems($item->value->value);
            if ($parsed === null || $parsed === []) {
                return null;
            }

            foreach ($parsed as $parsedItem) {
                $items[] = $parsedItem;
            }
            $changed = true;
        }

        if (!$changed) {
            return null;
        }

        $node->args = [$this->nodeFactory->createArg(new Array_($items))];

        return $node;
    }

    /**
     * Parse a sort string ("Title", "Title DESC", "Sort ASC, Title DESC") into
     * column => direction array items. Returns null for raw SQL expressions
     * (containing parentheses), which must not be rewritten.
     *
     * @return ArrayItem[]|null
     */
    private function parseSortStringToItems(string $sortString): ?array
    {
        // Handle SQL functions or complex expressions - skip them
        if (strpos($sortString, '(') !== false || strpos($sortString, ')') !== false) {
            return null;
        }

        $parts = explode(',', $sortString);
        $items = [];
        foreach ($parts as $part) {
            $part = trim($part);
            if ($part === '') {
                continue;
            }

            $subParts = preg_split('/\s+/', $part);
            $field = $subParts[0];
            $direction = 'ASC';
            if (isset($subParts[1])) {
                $dir = strtoupper($subParts[1]);
                if (in_array($dir, ['ASC', 'DESC'], true)) {
                    $direction = $dir;
                }
            }

            $items[] = new ArrayItem(new String_($direction), new String_($field));
        }

        return $items;
    }
}
