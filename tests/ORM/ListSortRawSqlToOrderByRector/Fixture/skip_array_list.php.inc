<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortRawSqlToOrderByRector\Fixture;

use SilverStripe\ORM\ArrayList;
use SilverStripe\ORM\DataObject;

class ArrayListSortObject extends DataObject
{
}

function arrayListSortTest()
{
    /** @var ArrayList $list */
    $list = ArrayList::create();

    $list->sort('RAND()');
}
?>
