<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortLegacyArrayToMapRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class SkipUnpackedObject extends DataObject
{
}

function skipUnpackedTest(array $sortArgs)
{
    /** @var DataList $list */
    $list = SkipUnpackedObject::get();

    $list->sort(...['Title DESC', 'Created']);
    $list->sort(...$sortArgs);
}
?>
