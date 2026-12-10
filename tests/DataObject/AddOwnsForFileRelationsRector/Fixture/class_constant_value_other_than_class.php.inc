<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\AddOwnsForFileRelationsRector\Fixture;

use SilverStripe\Assets\File;
use SilverStripe\ORM\DataObject;
use SilverStripe\Security\Member;

class FileWithReviewerConstant extends File
{
    public const REVIEWER = Member::class;
}

class ClassConstantValueOtherThanClass extends DataObject
{
    private static $has_one = [
        'Reviewer' => FileWithReviewerConstant::REVIEWER,
        'Attachment' => File::class,
    ];
}

?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\AddOwnsForFileRelationsRector\Fixture;

use SilverStripe\Assets\File;
use SilverStripe\ORM\DataObject;
use SilverStripe\Security\Member;

class FileWithReviewerConstant extends File
{
    public const REVIEWER = Member::class;
}

class ClassConstantValueOtherThanClass extends DataObject
{
    private static $owns = ['Attachment'];

    private static $has_one = [
        'Reviewer' => FileWithReviewerConstant::REVIEWER,
        'Attachment' => File::class,
    ];
}

?>
