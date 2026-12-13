<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortLegacyArrayToMapRector\Fixture;

use SilverStripe\ORM\ArrayList;

function skipArrayListTest()
{
    // ArrayList still accepts list-style arrays in 5.0: 'Title,Created DESC'
    // sorts descending by the single in-memory key "Title,Created"
    /** @var ArrayList $list */
    $list = ArrayList::create();

    $list->sort(['Title,Created DESC']);
    $list->sort(['Title DESC']);
}
?>
