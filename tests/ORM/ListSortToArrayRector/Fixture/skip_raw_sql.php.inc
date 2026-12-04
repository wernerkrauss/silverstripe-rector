<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class SkipRawSqlSortObject extends DataObject
{
}

function skipRawSqlSortTest()
{
    /** @var DataList $list */
    $list = SkipRawSqlSortObject::get();

    $list->sort('RAND()');
    $list->sort('IF(ID > 10, 1, 0) DESC');
    $list->sort(['IF(ID > 10, 1, 0) DESC']);
}
?>
