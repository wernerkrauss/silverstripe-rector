<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortRawSqlToOrderByRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class RawListObject extends DataObject
{
}

function rawListTest()
{
    /** @var DataList $list */
    $list = RawListObject::get();

    $list->sort(['RAND()']);
    $list->sort(['IF(ID > 10, 1, 0) DESC', 'Title ASC']);
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortRawSqlToOrderByRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class RawListObject extends DataObject
{
}

function rawListTest()
{
    /** @var DataList $list */
    $list = RawListObject::get();

    $list->orderBy('RAND()');
    $list->orderBy('IF(ID > 10, 1, 0) DESC, Title ASC');
}
?>
