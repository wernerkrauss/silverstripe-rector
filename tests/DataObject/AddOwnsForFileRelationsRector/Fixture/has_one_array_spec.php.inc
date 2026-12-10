<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\AddOwnsForFileRelationsRector\Fixture;

use SilverStripe\Assets\File;
use SilverStripe\ORM\DataObject;

class HasOneArraySpec extends DataObject
{
    private static $has_one = [
        'Cover' => ['class' => File::class],
    ];
}

?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\AddOwnsForFileRelationsRector\Fixture;

use SilverStripe\Assets\File;
use SilverStripe\ORM\DataObject;

class HasOneArraySpec extends DataObject
{
    private static $owns = ['Cover'];

    private static $has_one = [
        'Cover' => ['class' => File::class],
    ];
}

?>
