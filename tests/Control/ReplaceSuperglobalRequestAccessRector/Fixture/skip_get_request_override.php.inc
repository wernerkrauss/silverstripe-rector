<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRector\Fixture;

use SilverStripe\Control\RequestHandler;

class SkipGetRequestOverride extends RequestHandler
{
    public function getRequest()
    {
        if ($_GET['preview'] ?? false) {
            return parent::getRequest();
        }

        return parent::getRequest();
    }
}

?>
