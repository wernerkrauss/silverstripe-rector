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
    use SortCallTrait;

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
// Raw SQL and dynamic values cannot be converted losslessly and are left unchanged
$list->sort('Score + Bonus DESC');
$list->sort($sortField);
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
$list->sort(['Title' => 'DESC']);
$list->sort(['Title' => 'ASC']);
$list->sort(['Title' => 'ASC', 'Created' => 'DESC']);
// Raw SQL and dynamic values cannot be converted losslessly and are left unchanged
$list->sort('Score + Bonus DESC');
$list->sort($sortField);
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

        if (!$this->hasPlainArgs($node)) {
            return null;
        }

        $args = $node->getArgs();
        $argsCount = count($args);
        if ($argsCount === 0 || $argsCount > 2) {
            return null;
        }

        $arg0 = $args[0]->value;

        // Arrays are left to ListSortLegacyArrayToMapRector (Silverstripe 5.0 set)
        if ($arg0 instanceof Array_) {
            return null;
        }

        if ($argsCount === 2) {
            $arg1 = $args[1]->value;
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
        if ($items === null) {
            return null;
        }

        $node->args = [$this->nodeFactory->createArg(new Array_($items))];

        return $node;
    }
}
