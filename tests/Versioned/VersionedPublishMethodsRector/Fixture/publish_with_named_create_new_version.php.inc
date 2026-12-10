<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Versioned\VersionedPublishMethodsRector\Fixture;

use SilverStripe\ORM\DataObject;

class PublishWithNamedCreateNewVersion
{
    public function publishArticle(DataObject $article)
    {
        $article->publish('Stage', 'Live', createNewVersion: false);
    }
}

?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Versioned\VersionedPublishMethodsRector\Fixture;

use SilverStripe\ORM\DataObject;

class PublishWithNamedCreateNewVersion
{
    public function publishArticle(DataObject $article)
    {
        $article->copyVersionToStage('Stage', 'Live');
    }
}

?>
