<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectStaticMethodsToFluentRector\Fixture;

use SilverStripe\ORM\DataObject;

$obj = DataObject::get_one(DataObject::class, "\"Title\" = 'About'", false);
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectStaticMethodsToFluentRector\Fixture;

use SilverStripe\ORM\DataObject;

$obj = \SilverStripe\ORM\DataObject::get(DataObject::class)->setUseCache(false)->where("\"Title\" = 'About'")->first();
?>
