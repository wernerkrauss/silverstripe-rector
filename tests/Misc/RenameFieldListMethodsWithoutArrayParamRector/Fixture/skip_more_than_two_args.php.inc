<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\RenameFieldListMethodsWithoutArrayParamRector\Fixture;

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;

class SkipMoreThanTwoArgs
{
    public function getCMSFields(FieldList $fields): void
    {
        $first = TextField::create('First');
        $second = TextField::create('Second');
        $fields->addFieldsToTab('Root.Main', $first, $second);
    }
}
