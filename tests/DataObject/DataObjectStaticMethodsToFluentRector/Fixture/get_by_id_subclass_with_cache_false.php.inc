<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectStaticMethodsToFluentRector\Fixture;

use SilverStripe\ORM\DataObject;

class Article extends DataObject
{
}

$id = 42;
$obj = Article::get_by_id($id, false);
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectStaticMethodsToFluentRector\Fixture;

use SilverStripe\ORM\DataObject;

class Article extends DataObject
{
}

$id = 42;
$obj = Article::get()->setUseCache(false)->byID($id);
?>
