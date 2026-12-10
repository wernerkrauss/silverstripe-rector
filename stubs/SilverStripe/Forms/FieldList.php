<?php

namespace SilverStripe\Forms;

use SilverStripe\Core\Injector\Injectable;

if (class_exists('SilverStripe\Forms\FieldList')) {
    return;
}
class FieldList
{
    use Injectable;

    public function dataFields(): array
    {
        return [];
    }

    public function getDataFields(): array
    {
        return [];
    }

    public function addFieldsToTab(string $tab, $fields): void
    {
    }

    public function addFieldToTab(string $tab, FormField $field): void
    {
    }

    public function removeFieldsFromTab(string $tab, $fields): void
    {
    }

    public function removeFieldFromTab(string $tab, $field): void
    {
    }
}
