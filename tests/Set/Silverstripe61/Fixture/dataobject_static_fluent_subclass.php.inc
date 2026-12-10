<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe61\Fixture;

use SilverStripe\ORM\DataObject;

class Article extends DataObject
{
    public function find()
    {
        $a = Article::get_by_id(42, false);
        $b = Article::get_one(['Title' => 'About']);
        return [$a, $b];
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe61\Fixture;

use SilverStripe\ORM\DataObject;

class Article extends DataObject
{
    public function find()
    {
        $a = Article::get()->setUseCache(false)->byID(42);
        $b = Article::get()->setUseCache(true)->filter(['Title' => 'About'])->first();
        return [$a, $b];
    }
}
?>
