<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Versioned\VersionedPublishMethodsRector\Fixture;

use SilverStripe\ORM\DataObject;

class SkipPublishWithSideEffectCreateNewVersion
{
    public function publishArticle(DataObject $article)
    {
        // Dropping the argument would skip the side effect, so the rewrite is skipped entirely.
        $article->publish('Stage', 'Live', createNewVersion: $this->shouldCreateNewVersion());
    }

    private function shouldCreateNewVersion(): bool
    {
        return true;
    }
}

?>
