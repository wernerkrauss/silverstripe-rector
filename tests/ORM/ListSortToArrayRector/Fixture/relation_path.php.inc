<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class RelationPathObject extends DataObject
{
}

function relationPathTest()
{
    /** @var DataList $list */
    $list = RelationPathObject::get();

    $list->sort('Author.Surname DESC');
    $list->sort('"Title" DESC, Created');
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\ListSortToArrayRector\Fixture;

use SilverStripe\ORM\DataList;
use SilverStripe\ORM\DataObject;

class RelationPathObject extends DataObject
{
}

function relationPathTest()
{
    /** @var DataList $list */
    $list = RelationPathObject::get();

    $list->sort(['Author.Surname' => 'DESC']);
    $list->sort(['"Title"' => 'DESC', 'Created' => 'ASC']);
}
?>
