<?php

namespace Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectStaticMethodsToFluentRector\Fixture;

use SilverStripe\ORM\DataObject;

$filter = ['ID' => 1];
$obj = DataObject::get_one(class: 'Page', filter: $filter);
