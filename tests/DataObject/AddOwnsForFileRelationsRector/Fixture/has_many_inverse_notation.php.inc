<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\AddOwnsForFileRelationsRector\Fixture;

use SilverStripe\Assets\Image;
use SilverStripe\ORM\DataObject;

class HasManyInverseNotation extends DataObject
{
    private static $has_many = [
        'Gallery' => Image::class . '.Product',
    ];
}

?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\AddOwnsForFileRelationsRector\Fixture;

use SilverStripe\Assets\Image;
use SilverStripe\ORM\DataObject;

class HasManyInverseNotation extends DataObject
{
    private static $owns = ['Gallery'];

    private static $has_many = [
        'Gallery' => Image::class . '.Product',
    ];
}

?>
