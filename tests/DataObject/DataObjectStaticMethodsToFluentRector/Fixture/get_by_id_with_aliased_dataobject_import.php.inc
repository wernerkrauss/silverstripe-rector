<?php

namespace App;

use SilverStripe\ORM\DataObject as Record;

$id = 123;
$obj = Record::get_by_id('App\MyPage', $id);
?>
-----
<?php

namespace App;

use SilverStripe\ORM\DataObject as Record;

$id = 123;
$obj = \SilverStripe\ORM\DataObject::get('App\MyPage')->setUseCache(true)->byID($id);
?>
