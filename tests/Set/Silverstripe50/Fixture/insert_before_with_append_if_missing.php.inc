<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe50\Fixture;

use SilverStripe\Forms\FieldList;

class InsertBeforeWithAppendIfMissing
{
    public function updateFields(FieldList $fields, $myField)
    {
        $fields->insertBefore($myField, 'Title', false);
        $fields->insertAfter($myField, 'Title');
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe50\Fixture;

use SilverStripe\Forms\FieldList;

class InsertBeforeWithAppendIfMissing
{
    public function updateFields(FieldList $fields, $myField)
    {
        $fields->insertBefore('Title', $myField, false);
        $fields->insertAfter('Title', $myField);
    }
}
?>
