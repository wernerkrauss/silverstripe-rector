<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\AddOwnsForFileRelationsRector\Fixture;

use SilverStripe\Assets\File;
use SilverStripe\Assets\Image;
use SilverStripe\ORM\DataObject;

class OwnsWithClassConstantEntry extends DataObject
{
    private const COVER = 'Cover';

    private static $has_one = [
        'Cover' => Image::class,
        'Attachment' => File::class,
    ];

    private static $owns = [self::COVER];
}

?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\AddOwnsForFileRelationsRector\Fixture;

use SilverStripe\Assets\File;
use SilverStripe\Assets\Image;
use SilverStripe\ORM\DataObject;

class OwnsWithClassConstantEntry extends DataObject
{
    private const COVER = 'Cover';

    private static $has_one = [
        'Cover' => Image::class,
        'Attachment' => File::class,
    ];

    private static $owns = [self::COVER, 'Attachment'];
}

?>
