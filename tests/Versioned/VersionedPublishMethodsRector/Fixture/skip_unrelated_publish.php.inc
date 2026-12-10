<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Versioned\VersionedPublishMethodsRector\Fixture;

use SilverStripe\Versioned\Versioned;

class SkipUnrelatedPublish
{
    public function run(Versioned $versioned)
    {
        // On the extension itself the old methods delegate to $this->owner; the target API does not
        // exist on the Versioned instance in CMS 5, so these calls stay unchanged.
        $versioned->publish('Stage', 'Live');
        $versioned->doPublish();
    }
}

?>
