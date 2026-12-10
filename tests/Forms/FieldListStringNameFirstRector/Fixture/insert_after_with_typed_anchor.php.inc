<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Forms\FieldListStringNameFirstRector\Fixture;

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\FormField;

class InsertAfterWithTypedAnchor
{
    public function updateFields(FieldList $fields, FormField $field, string $anchor)
    {
        $fields->insertAfter($field, $anchor);
    }
}

?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Forms\FieldListStringNameFirstRector\Fixture;

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\FormField;

class InsertAfterWithTypedAnchor
{
    public function updateFields(FieldList $fields, FormField $field, string $anchor)
    {
        $fields->insertAfter($anchor, $field);
    }
}

?>
