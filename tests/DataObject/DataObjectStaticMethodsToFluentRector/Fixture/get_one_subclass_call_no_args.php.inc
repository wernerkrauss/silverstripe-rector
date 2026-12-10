<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectStaticMethodsToFluentRector\Fixture;

use SilverStripe\ORM\DataObject;

class MyPage extends DataObject
{
    public function findFirst()
    {
        return MyPage::get_one();
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectStaticMethodsToFluentRector\Fixture;

use SilverStripe\ORM\DataObject;

class MyPage extends DataObject
{
    public function findFirst()
    {
        return MyPage::get()->setUseCache(true)->first();
    }
}
?>
