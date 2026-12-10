<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\RenameFieldListMethodsWithoutArrayParamRector\Fixture;

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;

class AddSingleFieldWithInsertBefore
{
    public function getCMSFields(FieldList $fields): void
    {
        $field = TextField::create('Title');
        $fields->addFieldsToTab('Root.Main', $field, 'Content');
    }
}
?>
-----
<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\RenameFieldListMethodsWithoutArrayParamRector\Fixture;

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;

class AddSingleFieldWithInsertBefore
{
    public function getCMSFields(FieldList $fields): void
    {
        $field = TextField::create('Title');
        $fields->addFieldToTab('Root.Main', $field, 'Content');
    }
}
?>
