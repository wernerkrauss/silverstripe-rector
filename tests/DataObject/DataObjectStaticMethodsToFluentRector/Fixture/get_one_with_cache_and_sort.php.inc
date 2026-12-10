<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectStaticMethodsToFluentRector\Fixture;

use SilverStripe\ORM\DataObject;

$filter = ['ID' => 1];
$obj = DataObject::get_one('Page', $filter, false, 'Title');
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectStaticMethodsToFluentRector\Fixture;

use SilverStripe\ORM\DataObject;

$filter = ['ID' => 1];
$obj = \SilverStripe\ORM\DataObject::get('Page')->setUseCache(false)->filter($filter)->sort('Title')->first();
?>
