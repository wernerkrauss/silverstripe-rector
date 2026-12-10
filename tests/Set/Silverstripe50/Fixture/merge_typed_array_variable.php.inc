<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe50\Fixture;

use SilverStripe\Core\Config\Config;

class MergeTypedArrayVariable
{
    public function configure(array $overrides)
    {
        Config::inst()->update('MyClass', 'defaults', $overrides);
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe50\Fixture;

use SilverStripe\Core\Config\Config;

class MergeTypedArrayVariable
{
    public function configure(array $overrides)
    {
        \SilverStripe\Core\Config\Config::modify()->merge('MyClass', 'defaults', $overrides);
    }
}
?>
