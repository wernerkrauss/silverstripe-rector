<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortLegacyArrayToMapRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class ExplicitNumericKeyObject extends DataObject
{
}

function explicitNumericKeyTest()
{
    /** @var DataList $list */
    $list = ExplicitNumericKeyObject::get();

    $list->sort([0 => 'Title DESC', 'Created']);
    $list->sort([0 => 'Sort', 1 => 'Title DESC']);
    $list->sort(['0' => 'Title DESC']);
    $list->sort([0 => 'Title DESC', 'Created' => 'ASC']);
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortLegacyArrayToMapRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class ExplicitNumericKeyObject extends DataObject
{
}

function explicitNumericKeyTest()
{
    /** @var DataList $list */
    $list = ExplicitNumericKeyObject::get();

    $list->sort(['Title' => 'DESC', 'Created' => 'ASC']);
    $list->sort(['Sort' => 'ASC', 'Title' => 'DESC']);
    $list->sort(['Title' => 'DESC']);
    $list->sort(['Title' => 'DESC', 'Created' => 'ASC']);
}
?>
