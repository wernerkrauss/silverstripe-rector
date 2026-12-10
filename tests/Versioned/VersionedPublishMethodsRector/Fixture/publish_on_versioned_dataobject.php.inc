<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Versioned\VersionedPublishMethodsRector\Fixture;

use SilverStripe\ORM\DataObject;
use SilverStripe\Versioned\Versioned;

class Article extends DataObject
{
    private static $extensions = [Versioned::class];
}

class PublishOnVersionedDataObject
{
    public function publishArticle(Article $article)
    {
        $article->doPublish();
        $article->publish('Stage', 'Live');
    }
}

?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Versioned\VersionedPublishMethodsRector\Fixture;

use SilverStripe\ORM\DataObject;
use SilverStripe\Versioned\Versioned;

class Article extends DataObject
{
    private static $extensions = [Versioned::class];
}

class PublishOnVersionedDataObject
{
    public function publishArticle(Article $article)
    {
        $article->publishRecursive();
        $article->copyVersionToStage('Stage', 'Live');
    }
}

?>
