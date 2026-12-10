<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRector\Fixture;

use SilverStripe\Control\Controller;
use SilverStripe\Core\Extension;

class SkipExtensionWithNullableOwner extends Extension
{
    /**
     * @var Controller|null
     */
    protected $owner;

    public function doSomething()
    {
        return $_POST['save'];
    }
}

?>
