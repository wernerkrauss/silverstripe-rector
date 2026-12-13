<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortLegacyArrayToMapRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class SkipCallableObject extends DataObject
{
}

function skipCallableTest()
{
    /** @var DataList $list */
    $list = SkipCallableObject::get();

    $callback = $list->sort(...);
}
?>
