<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortLegacyArrayToMapRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class MixedArrayObject extends DataObject
{
}

function mixedArrayTest()
{
    /** @var DataList $list */
    $list = MixedArrayObject::get();

    $list->sort(['Title' => 'DESC', 'Created ASC']);
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortLegacyArrayToMapRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class MixedArrayObject extends DataObject
{
}

function mixedArrayTest()
{
    /** @var DataList $list */
    $list = MixedArrayObject::get();

    $list->sort(['Title' => 'DESC', 'Created' => 'ASC']);
}
?>
