<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class SkipArrayObject extends DataObject
{
}

function skipArrayTest()
{
    /** @var DataList $list */
    $list = SkipArrayObject::get();

    $list->sort(['Title' => 'DESC']);
    $list->sort(['Title DESC']);
}
?>
