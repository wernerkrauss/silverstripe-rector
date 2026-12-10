<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectStaticMethodsToFluentRector\Fixture;

use SilverStripe\ORM\DataObject;

class MyDataObject extends DataObject
{
}

$id = 123;
$useCache = false;
$obj = DataObject::get_by_id(MyDataObject::class, $id, $useCache);
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectStaticMethodsToFluentRector\Fixture;

use SilverStripe\ORM\DataObject;

class MyDataObject extends DataObject
{
}

$id = 123;
$useCache = false;
$obj = \SilverStripe\ORM\DataObject::get(MyDataObject::class)->setUseCache($useCache)->byID($id);
?>
