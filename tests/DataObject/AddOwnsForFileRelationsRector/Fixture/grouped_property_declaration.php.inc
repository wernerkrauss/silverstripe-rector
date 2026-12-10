<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\AddOwnsForFileRelationsRector\Fixture;

use SilverStripe\Assets\File;
use SilverStripe\Assets\Image;
use SilverStripe\ORM\DataObject;

class GroupedPropertyDeclaration extends DataObject
{
    private static $has_one = ['Cover' => Image::class, 'Attachment' => File::class], $owns = ['Cover'];
}

?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\AddOwnsForFileRelationsRector\Fixture;

use SilverStripe\Assets\File;
use SilverStripe\Assets\Image;
use SilverStripe\ORM\DataObject;

class GroupedPropertyDeclaration extends DataObject
{
    private static $has_one = ['Cover' => Image::class, 'Attachment' => File::class], $owns = ['Cover', 'Attachment'];
}

?>
