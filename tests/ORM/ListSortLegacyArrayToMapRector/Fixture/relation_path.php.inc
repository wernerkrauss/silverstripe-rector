<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortLegacyArrayToMapRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class RelationPathObject extends DataObject
{
}

function relationPathTest()
{
    /** @var DataList $list */
    $list = RelationPathObject::get();

    $list->sort(['Author.Surname DESC', '"Title"']);
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortLegacyArrayToMapRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class RelationPathObject extends DataObject
{
}

function relationPathTest()
{
    /** @var DataList $list */
    $list = RelationPathObject::get();

    $list->sort(['Author.Surname' => 'DESC', '"Title"' => 'ASC']);
}
?>
