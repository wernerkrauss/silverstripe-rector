<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

use SilverStripe\Model\ModelData;

class ForTemplatePage extends ModelData
{
    public function forTemplate()
    {
        return 'foo';
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

use SilverStripe\Model\ModelData;

class ForTemplatePage extends ModelData
{
    public function forTemplate(): string
    {
        return 'foo';
    }
}
?>
