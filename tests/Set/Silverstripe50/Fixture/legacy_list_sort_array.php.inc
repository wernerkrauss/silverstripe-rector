<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe50\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class LegacyListSortArrayObject extends DataObject
{
}

function legacyListSortArrayTest()
{
    /** @var DataList $list */
    $list = LegacyListSortArrayObject::get();

    $list->sort(['LastReply DESC']);
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe50\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class LegacyListSortArrayObject extends DataObject
{
}

function legacyListSortArrayTest()
{
    /** @var DataList $list */
    $list = LegacyListSortArrayObject::get();

    $list->sort(['LastReply' => 'DESC']);
}
?>
