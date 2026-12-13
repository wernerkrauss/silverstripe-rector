<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortLegacyArrayToMapRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class SkipNumericKeyDynamicObject extends DataObject
{
}

function skipNumericKeyDynamicTest($sortField)
{
    /** @var DataList $list */
    $list = SkipNumericKeyDynamicObject::get();

    $list->sort([0 => $sortField]);
    $list->sort([0 => 'RAND()']);
}
?>
