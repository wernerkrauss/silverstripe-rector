<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortLegacyArrayToMapRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class LegacyListObject extends DataObject
{
}

function legacyListTest()
{
    /** @var DataList $list */
    $list = LegacyListObject::get();

    $list->sort(['Title DESC']);
    $list->sort(['LastReply DESC']);
    $list->sort(['Title']);
    $list->sort(['Sort ASC', 'Title DESC']);
    $list->sort(['Sort ASC, Title DESC']);
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortLegacyArrayToMapRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class LegacyListObject extends DataObject
{
}

function legacyListTest()
{
    /** @var DataList $list */
    $list = LegacyListObject::get();

    $list->sort(['Title' => 'DESC']);
    $list->sort(['LastReply' => 'DESC']);
    $list->sort(['Title' => 'ASC']);
    $list->sort(['Sort' => 'ASC', 'Title' => 'DESC']);
    $list->sort(['Sort' => 'ASC', 'Title' => 'DESC']);
}
?>
