<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class TwoSortObject extends DataObject
{
}

function twoSortTest()
{
    /** @var DataList $list */
    $list = TwoSortObject::get();

    $list->sort('Title', 'DESC');
    $list->sort('Created', 'ASC');
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class TwoSortObject extends DataObject
{
}

function twoSortTest()
{
    /** @var DataList $list */
    $list = TwoSortObject::get();

    $list->sort(['Title' => 'DESC']);
    $list->sort(['Created' => 'ASC']);
}
?>
