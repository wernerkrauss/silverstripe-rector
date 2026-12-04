<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortRawSqlToOrderByRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class RawMapObject extends DataObject
{
}

function rawMapTest()
{
    /** @var DataList $list */
    $list = RawMapObject::get();

    $list->sort(['IF(ID > 10, 1, 0)' => 'DESC', 'Title' => 'ASC']);
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortRawSqlToOrderByRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class RawMapObject extends DataObject
{
}

function rawMapTest()
{
    /** @var DataList $list */
    $list = RawMapObject::get();

    $list->orderBy('IF(ID > 10, 1, 0) DESC, Title ASC');
}
?>
