<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class SkipArithmeticObject extends DataObject
{
}

function skipArithmeticTest()
{
    /** @var DataList $list */
    $list = SkipArithmeticObject::get();

    $list->sort('Score + Bonus DESC');
    $list->sort('Title ASC, Score * 2 DESC');
    $list->sort('Title DESC NULLS LAST');
}
?>
