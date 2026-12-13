<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortLegacyArrayToMapRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class SkipRawSqlObject extends DataObject
{
}

function skipRawSqlTest()
{
    /** @var DataList $list */
    $list = SkipRawSqlObject::get();

    $list->sort(['RAND()']);
    $list->sort(['IF(ID > 10, 1, 0) DESC']);
    $list->sort(['Title' => 'DESC', 'RAND()']);
}
?>
