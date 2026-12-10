<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectStaticMethodsToFluentRector\Fixture;

use SilverStripe\ORM\DataObject;

class Article extends DataObject
{
}

$obj = Article::get_by_id(42);
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectStaticMethodsToFluentRector\Fixture;

use SilverStripe\ORM\DataObject;

class Article extends DataObject
{
}

$obj = Article::get()->setUseCache(true)->byID(42);
?>
