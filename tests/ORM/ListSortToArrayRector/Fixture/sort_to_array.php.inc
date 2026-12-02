<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class MyDataObject extends DataObject
{
}

function sortTest(string $dynamicField)
{
    /** @var DataList $list */
    $list = MyDataObject::get();

    // Two arguments
    $list->sort('Title', 'DESC');
    $list->sort('Created', 'ASC');

    // One argument
    $list->sort('Title');
    $list->sort('Title ASC');
    $list->sort('Title DESC');

    // Multiple fields in one string
    $list->sort('Sort ASC, Title ASC');
    $list->sort('Created DESC, ID ASC');
    $list->sort('Field1, Field2 DESC');

    // Already a map - left untouched
    $list->sort(['Title' => 'ASC']);
    $list->sort(['Title' => 'DESC', 'Created' => 'ASC']);

    // Legacy list-style array ("Column DIRECTION" strings) - normalised to a map
    $list->sort(['Title DESC']);
    $list->sort(['LastReply DESC']);
    $list->sort(['Title']);
    $list->sort(['Sort ASC', 'Title DESC']);

    // Mixed map + legacy list entry
    $list->sort(['Title' => 'DESC', 'Created ASC']);

    // Complex SQL - should be skipped
    $list->sort('RAND()');
    $list->sort('IF(ID > 10, 1, 0) DESC');
    $list->sort(['IF(ID > 10, 1, 0) DESC']);

    // Non-literal array entry - cannot be rewritten statically, skipped
    $list->sort([$dynamicField]);
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class MyDataObject extends DataObject
{
}

function sortTest(string $dynamicField)
{
    /** @var DataList $list */
    $list = MyDataObject::get();

    // Two arguments
    $list->sort(['Title' => 'DESC']);
    $list->sort(['Created' => 'ASC']);

    // One argument
    $list->sort(['Title' => 'ASC']);
    $list->sort(['Title' => 'ASC']);
    $list->sort(['Title' => 'DESC']);

    // Multiple fields in one string
    $list->sort(['Sort' => 'ASC', 'Title' => 'ASC']);
    $list->sort(['Created' => 'DESC', 'ID' => 'ASC']);
    $list->sort(['Field1' => 'ASC', 'Field2' => 'DESC']);

    // Already a map - left untouched
    $list->sort(['Title' => 'ASC']);
    $list->sort(['Title' => 'DESC', 'Created' => 'ASC']);

    // Legacy list-style array ("Column DIRECTION" strings) - normalised to a map
    $list->sort(['Title' => 'DESC']);
    $list->sort(['LastReply' => 'DESC']);
    $list->sort(['Title' => 'ASC']);
    $list->sort(['Sort' => 'ASC', 'Title' => 'DESC']);

    // Mixed map + legacy list entry
    $list->sort(['Title' => 'DESC', 'Created' => 'ASC']);

    // Complex SQL - should be skipped
    $list->sort('RAND()');
    $list->sort('IF(ID > 10, 1, 0) DESC');
    $list->sort(['IF(ID > 10, 1, 0) DESC']);

    // Non-literal array entry - cannot be rewritten statically, skipped
    $list->sort([$dynamicField]);
}
?>
