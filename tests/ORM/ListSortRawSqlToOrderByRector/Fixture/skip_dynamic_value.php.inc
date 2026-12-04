<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortRawSqlToOrderByRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class DynamicValueObject extends DataObject
{
}

function dynamicValueTest(string $dynamicSort)
{
    /** @var DataList $list */
    $list = DynamicValueObject::get();

    $list->sort($dynamicSort);
    $list->sort([$dynamicSort, 'RAND()']);
    $list->sort('RAND()', $dynamicSort);
}
?>
