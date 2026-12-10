<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Config\ConfigUpdateToSetMergeRector\Fixture;

use SilverStripe\Core\Config\Config;

class SkipUnknownConfigValueType
{
    public function configure($overrides)
    {
        Config::inst()->update('MyClass', 'defaults', $overrides);
    }
}

?>
