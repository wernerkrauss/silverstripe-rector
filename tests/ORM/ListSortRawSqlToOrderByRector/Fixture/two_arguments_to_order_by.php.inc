<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortRawSqlToOrderByRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class RawTwoArgsObject extends DataObject
{
}

function rawTwoArgsTest()
{
    /** @var DataList $list */
    $list = RawTwoArgsObject::get();

    $list->sort('IF(ID > 10, 1, 0)', 'DESC');
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortRawSqlToOrderByRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class RawTwoArgsObject extends DataObject
{
}

function rawTwoArgsTest()
{
    /** @var DataList $list */
    $list = RawTwoArgsObject::get();

    $list->orderBy('IF(ID > 10, 1, 0) DESC');
}
?>
