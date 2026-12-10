<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortLegacyArrayToMapRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class SkipDynamicObject extends DataObject
{
}

function skipDynamicTest(string $dynamicField, array $fields)
{
    /** @var DataList $list */
    $list = SkipDynamicObject::get();

    $list->sort([$dynamicField]);
    $list->sort(['Title DESC', $dynamicField]);
    $list->sort([...$fields]);
}
?>
