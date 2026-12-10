<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRector\Fixture;

use SilverStripe\Control\Controller;
use SilverStripe\Core\Extension;
use SilverStripe\ORM\DataObject;

class SkipExtensionWithMixedOwner extends Extension
{
    /**
     * @var Controller|DataObject
     */
    protected $owner;

    public function doSomething()
    {
        return $_GET['page'];
    }
}

?>
