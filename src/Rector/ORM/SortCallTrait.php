<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\ORM;

use PhpParser\Node\Expr\ArrayItem;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Scalar\String_;

/**
 * Shared helpers for the rules that rewrite DataList/ArrayList::sort() calls.
 */
trait SortCallTrait
{
    /**
     * Only plain positional arguments can be mapped statically. First-class
     * callables ($list->sort(...)) have no arguments at all, and unpacked or
     * named arguments do not tell how many arguments arrive at runtime.
     */
    private function hasPlainArgs(MethodCall $node): bool
    {
        if ($node->isFirstClassCallable()) {
            return false;
        }

        foreach ($node->getArgs() as $arg) {
            if ($arg->unpack || $arg->name !== null) {
                return false;
            }
        }

        return true;
    }

    /**
     * Parse a sort string ("Title", "Title DESC", "Sort ASC, Author.Surname DESC")
     * into column => direction array items. Returns null as soon as one clause is
     * anything but a field with an optional direction (raw SQL such as "RAND()" or
     * "Score + Bonus DESC"), so a call is either converted completely or not at all.
     *
     * @return ArrayItem[]|null
     */
    private function parseSortStringToItems(string $sortString): ?array
    {
        // A clause that can be rewritten losslessly: a field name, either quoted
        // ("Title") or as a plain/relation path (Title, Author.Surname), optionally
        // followed by ASC or DESC. A constant would need PHP 8.2 inside a trait.
        $clausePattern = '/^(?<field>"[A-Za-z_]\w*"|[A-Za-z_]\w*(?:\.[A-Za-z_]\w*)*)(?:\s+(?<direction>ASC|DESC))?$/i';

        $items = [];
        foreach (explode(',', $sortString) as $clause) {
            $clause = trim($clause);
            if ($clause === '') {
                continue;
            }

            if (preg_match($clausePattern, $clause, $matches) !== 1) {
                return null;
            }

            $direction = isset($matches['direction']) ? strtoupper($matches['direction']) : 'ASC';
            $items[] = new ArrayItem(new String_($direction), new String_($matches['field']));
        }

        return $items === [] ? null : $items;
    }
}
