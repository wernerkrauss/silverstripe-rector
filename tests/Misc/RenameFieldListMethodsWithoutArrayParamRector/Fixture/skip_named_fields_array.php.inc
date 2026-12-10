<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\RenameFieldListMethodsWithoutArrayParamRector\Fixture;

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;

class SkipNamedFieldsArray
{
    public function getCMSFields(FieldList $fields): void
    {
        $field = TextField::create('Title');
        $fields->addFieldsToTab(fields: [$field], tabName: 'Root.Main');
    }
}
