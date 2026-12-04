<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class SkipMapSortObject extends DataObject
{
}

function skipMapSortTest()
{
    /** @var DataList $list */
    $list = SkipMapSortObject::get();

    $list->sort(['Title' => 'ASC']);
    $list->sort(['Title' => 'DESC', 'Created' => 'ASC']);
}
?>
