<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortLegacyArrayToMapRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class SkipMapObject extends DataObject
{
}

function skipMapTest()
{
    /** @var DataList $list */
    $list = SkipMapObject::get();

    $list->sort(['Title' => 'ASC']);
    $list->sort(['Title' => 'DESC', 'Created' => 'ASC']);
}
?>
