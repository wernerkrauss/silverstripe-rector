<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\ORM;

use PhpParser\Node;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\ArrayItem;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar\String_;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

/**
 * Since Silverstripe 5.0 DataList::sort() validates its columns and rejects raw SQL
 * ("Invalid sort column ..."); raw SQL has to go through DataList::orderBy() instead.
 *
 * @see \Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortRawSqlToOrderByRector\ListSortRawSqlToOrderByRectorTest
 */
final class ListSortRawSqlToOrderByRector extends AbstractRector implements DocumentedRuleInterface
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Silverstripe 5.0: Replace DataList::sort() calls containing raw SQL with orderBy()',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
$list->sort('RAND()');
$list->sort('IF(ID > 10, 1, 0)', 'DESC');
$list->sort(['IF(ID > 10, 1, 0) DESC', 'Title ASC']);
// Dynamic values cannot be resolved statically and are left unchanged - check them manually
$list->sort([$sortExpression]);
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
$list->orderBy('RAND()');
$list->orderBy('IF(ID > 10, 1, 0) DESC');
$list->orderBy('IF(ID > 10, 1, 0) DESC, Title ASC');
// Dynamic values cannot be resolved statically and are left unchanged - check them manually
$list->sort([$sortExpression]);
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

        // ArrayList has no orderBy(); only DataList (and its subclasses) can take raw SQL
        if (!$this->isObjectType($node->var, new ObjectType(\SilverStripe\ORM\DataList::class))) {
            return null;
        }

        $orderBy = $this->resolveOrderByString($node);
        if ($orderBy === null || !$this->isRawSql($orderBy)) {
            return null;
        }

        $node->name = new Identifier('orderBy');
        $node->args = [$this->nodeFactory->createArg(new String_($orderBy))];

        return $node;
    }

    /**
     * Build the ORDER BY clause from the literal sort() arguments, or null if any
     * part of it is not a string literal and cannot be resolved statically.
     */
    private function resolveOrderByString(MethodCall $node): ?string
    {
        $args = $node->getArgs();
        $argsCount = count($args);
        if ($argsCount === 0 || $argsCount > 2) {
            return null;
        }

        $arg0 = $args[0]->value;

        if ($argsCount === 2) {
            $arg1 = $args[1]->value;
            if (!$arg0 instanceof String_ || !$arg1 instanceof String_) {
                return null;
            }

            return $arg0->value . ' ' . $arg1->value;
        }

        if ($arg0 instanceof String_) {
            return $arg0->value;
        }

        if (!$arg0 instanceof Array_ || $arg0->items === []) {
            return null;
        }

        $parts = [];
        foreach ($arg0->items as $item) {
            if (!$item instanceof ArrayItem || !$item->value instanceof String_) {
                return null;
            }

            if (!$item->key instanceof \PhpParser\Node\Expr) {
                // List entry, e.g. 'RAND()' or 'Title DESC'
                $parts[] = $item->value->value;
                continue;
            }

            // Map entry, e.g. 'RAND()' => 'ASC'
            if (!$item->key instanceof String_) {
                return null;
            }
            $parts[] = $item->key->value . ' ' . $item->value->value;
        }

        return implode(', ', $parts);
    }

    /**
     * Same heuristic as ListSortToArrayRector: function calls and other
     * expressions are recognised by their parentheses.
     */
    private function isRawSql(string $sort): bool
    {
        return strpos($sort, '(') !== false || strpos($sort, ')') !== false;
    }
}
