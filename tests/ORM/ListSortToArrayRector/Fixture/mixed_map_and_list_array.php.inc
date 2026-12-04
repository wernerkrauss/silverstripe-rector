<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class MixedArraySortObject extends DataObject
{
}

function mixedArraySortTest()
{
    /** @var DataList $list */
    $list = MixedArraySortObject::get();

    $list->sort(['Title' => 'DESC', 'Created ASC']);
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class MixedArraySortObject extends DataObject
{
}

function mixedArraySortTest()
{
    /** @var DataList $list */
    $list = MixedArraySortObject::get();

    $list->sort(['Title' => 'DESC', 'Created' => 'ASC']);
}
?>
