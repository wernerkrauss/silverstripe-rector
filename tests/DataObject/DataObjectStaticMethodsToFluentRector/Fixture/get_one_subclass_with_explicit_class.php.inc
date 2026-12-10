<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectStaticMethodsToFluentRector\Fixture;

use SilverStripe\ORM\DataObject;

class Article extends DataObject
{
    public function findArticle()
    {
        return Article::get_one(Article::class, ['Title' => 'About'], false, 'Title');
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectStaticMethodsToFluentRector\Fixture;

use SilverStripe\ORM\DataObject;

class Article extends DataObject
{
    public function findArticle()
    {
        return Article::get(Article::class)->setUseCache(false)->filter(['Title' => 'About'])->sort('Title')->first();
    }
}
?>
