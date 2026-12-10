<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortLegacyArrayToMapRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class SkipStringObject extends DataObject
{
}

function skipStringTest()
{
    /** @var DataList $list */
    $list = SkipStringObject::get();

    $list->sort('Title DESC');
    $list->sort('Title', 'DESC');
}
?>
