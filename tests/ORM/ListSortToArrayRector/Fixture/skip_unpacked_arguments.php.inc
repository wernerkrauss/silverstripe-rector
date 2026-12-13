<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class SkipUnpackedObject extends DataObject
{
}

function skipUnpackedTest(array $sortArgs)
{
    /** @var DataList $list */
    $list = SkipUnpackedObject::get();

    $list->sort(...['Title', 'DESC']);
    $list->sort(...$sortArgs);
}
?>
