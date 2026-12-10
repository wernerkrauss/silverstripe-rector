<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\RenameFieldListMethodsWithoutArrayParamRector\Fixture;

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\FormField;

class SkipIterableFieldCollection
{
    /**
     * @param iterable<FormField> $collection
     */
    public function getCMSFields(FieldList $fields, iterable $collection): void
    {
        $fields->addFieldsToTab('Root.Main', $collection);
    }

    /**
     * @param array<FormField>|FormField $value
     */
    public function withUncertainType(FieldList $fields, $value): void
    {
        $fields->addFieldsToTab('Root.Main', $value);
    }
}
