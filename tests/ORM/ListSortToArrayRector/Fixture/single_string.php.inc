<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class SingleStringSortObject extends DataObject
{
}

function singleStringSortTest()
{
    /** @var DataList $list */
    $list = SingleStringSortObject::get();

    $list->sort('Title');
    $list->sort('Title ASC');
    $list->sort('Title DESC');
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class SingleStringSortObject extends DataObject
{
}

function singleStringSortTest()
{
    /** @var DataList $list */
    $list = SingleStringSortObject::get();

    $list->sort(['Title' => 'ASC']);
    $list->sort(['Title' => 'ASC']);
    $list->sort(['Title' => 'DESC']);
}
?>
