<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class LegacyListSortObject extends DataObject
{
}

function legacyListSortTest()
{
    /** @var DataList $list */
    $list = LegacyListSortObject::get();

    $list->sort(['Title DESC']);
    $list->sort(['Title']);
    $list->sort(['Sort ASC', 'Title DESC']);
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class LegacyListSortObject extends DataObject
{
}

function legacyListSortTest()
{
    /** @var DataList $list */
    $list = LegacyListSortObject::get();

    $list->sort(['Title' => 'DESC']);
    $list->sort(['Title' => 'ASC']);
    $list->sort(['Sort' => 'ASC', 'Title' => 'DESC']);
}
?>
