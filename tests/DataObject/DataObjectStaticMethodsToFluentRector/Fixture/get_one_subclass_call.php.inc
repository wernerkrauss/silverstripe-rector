<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectStaticMethodsToFluentRector\Fixture;

use SilverStripe\ORM\DataObject;

class MyPage extends DataObject
{
    public function findPage()
    {
        return MyPage::get_one(['Title' => 'About']);
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectStaticMethodsToFluentRector\Fixture;

use SilverStripe\ORM\DataObject;

class MyPage extends DataObject
{
    public function findPage()
    {
        return MyPage::get()->setUseCache(true)->filter(['Title' => 'About'])->first();
    }
}
?>
