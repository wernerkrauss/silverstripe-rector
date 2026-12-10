<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\RenameFieldListMethodsWithoutArrayParamRector\Fixture;

class CustomList
{
    public function addFieldsToTab(string $tab, $field): void
    {
    }

    public function removeFieldsFromTab(string $tab, $field): void
    {
    }
}

class SomeClass
{
    public function doSomething(CustomList $list, $field): void
    {
        $list->addFieldsToTab('Root.Main', $field);
        $list->removeFieldsFromTab('Root.Main', $field);
    }
}
