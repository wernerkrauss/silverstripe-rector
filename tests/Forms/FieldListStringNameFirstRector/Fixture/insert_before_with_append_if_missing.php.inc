<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Forms\FieldListStringNameFirstRector\Fixture;

use SilverStripe\Forms\FieldList;

class InsertBeforeWithAppendIfMissing
{
    public function updateFields(FieldList $fields, $myField)
    {
        $fields->insertBefore($myField, 'Title', false);
    }
}

?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Forms\FieldListStringNameFirstRector\Fixture;

use SilverStripe\Forms\FieldList;

class InsertBeforeWithAppendIfMissing
{
    public function updateFields(FieldList $fields, $myField)
    {
        $fields->insertBefore('Title', $myField, false);
    }
}

?>
