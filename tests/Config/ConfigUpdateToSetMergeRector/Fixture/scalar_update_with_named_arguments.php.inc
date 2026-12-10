<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Config\ConfigUpdateToSetMergeRector\Fixture;

use SilverStripe\Core\Config\Config;

class ScalarUpdateWithNamedArguments
{
    public function configure()
    {
        Config::inst()->update(class: 'MyClass', name: 'flag', value: false);
    }
}

?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Config\ConfigUpdateToSetMergeRector\Fixture;

use SilverStripe\Core\Config\Config;

class ScalarUpdateWithNamedArguments
{
    public function configure()
    {
        \SilverStripe\Core\Config\Config::modify()->set('MyClass', 'flag', false);
    }
}

?>
