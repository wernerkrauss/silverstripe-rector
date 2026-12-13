<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class SkipDynamicObject extends DataObject
{
}

function skipDynamicTest(string $dynamicField)
{
    /** @var DataList $list */
    $list = SkipDynamicObject::get();

    $list->sort($dynamicField);
}
?>
