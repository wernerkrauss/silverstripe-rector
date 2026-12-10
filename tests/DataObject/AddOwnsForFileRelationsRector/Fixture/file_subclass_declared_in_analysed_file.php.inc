<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\AddOwnsForFileRelationsRector\Fixture;

use SilverStripe\Assets\Image;
use SilverStripe\ORM\DataObject;

class AnalysedFileImage extends Image
{
}

class FileSubclassDeclaredInAnalysedFile extends DataObject
{
    private static $has_one = [
        'Photo' => AnalysedFileImage::class,
    ];
}

?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\AddOwnsForFileRelationsRector\Fixture;

use SilverStripe\Assets\Image;
use SilverStripe\ORM\DataObject;

class AnalysedFileImage extends Image
{
}

class FileSubclassDeclaredInAnalysedFile extends DataObject
{
    private static $owns = ['Photo'];

    private static $has_one = [
        'Photo' => AnalysedFileImage::class,
    ];
}

?>
