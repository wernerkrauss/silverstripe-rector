<?php

namespace App;

use SilverStripe\ORM\DataObject as Record;

$filter = ['Title' => 'About'];
$obj = Record::get_one(Record::class, $filter);
?>
-----
<?php

namespace App;

use SilverStripe\ORM\DataObject as Record;

$filter = ['Title' => 'About'];
$obj = \SilverStripe\ORM\DataObject::get(Record::class)->setUseCache(true)->filter($filter)->first();
?>
