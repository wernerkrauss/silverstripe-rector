<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\ForTemplateReturnTypeRector\Fixture;

use SilverStripe\Model\ModelData;

class MyModel extends ModelData
{
    public function forTemplate()
    {
        return 'foo';
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\ForTemplateReturnTypeRector\Fixture;

use SilverStripe\Model\ModelData;

class MyModel extends ModelData
{
    public function forTemplate(): string
    {
        return 'foo';
    }
}
?>
