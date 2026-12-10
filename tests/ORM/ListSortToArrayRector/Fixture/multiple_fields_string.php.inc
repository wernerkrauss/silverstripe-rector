<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class MultipleFieldsSortObject extends DataObject
{
}

function multipleFieldsSortTest()
{
    /** @var DataList $list */
    $list = MultipleFieldsSortObject::get();

    $list->sort('Sort ASC, Title ASC');
    $list->sort('Created DESC, ID ASC');
    $list->sort('Field1, Field2 DESC');
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class MultipleFieldsSortObject extends DataObject
{
}

function multipleFieldsSortTest()
{
    /** @var DataList $list */
    $list = MultipleFieldsSortObject::get();

    $list->sort(['Sort' => 'ASC', 'Title' => 'ASC']);
    $list->sort(['Created' => 'DESC', 'ID' => 'ASC']);
    $list->sort(['Field1' => 'ASC', 'Field2' => 'DESC']);
}
?>
