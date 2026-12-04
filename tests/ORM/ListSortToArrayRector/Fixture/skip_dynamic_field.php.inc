<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class SkipDynamicSortObject extends DataObject
{
}

function skipDynamicSortTest(string $dynamicField)
{
    /** @var DataList $list */
    $list = SkipDynamicSortObject::get();

    $list->sort($dynamicField);
    $list->sort([$dynamicField]);
}
?>
