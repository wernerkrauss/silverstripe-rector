<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortRawSqlToOrderByRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class PlainColumnsObject extends DataObject
{
}

function plainColumnsTest()
{
    /** @var DataList $list */
    $list = PlainColumnsObject::get();

    $list->sort('Title DESC');
    $list->sort('Title', 'DESC');
    $list->sort(['Title' => 'DESC']);
}
?>
