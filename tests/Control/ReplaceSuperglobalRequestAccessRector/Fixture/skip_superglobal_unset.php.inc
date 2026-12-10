<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRector\Fixture;

use SilverStripe\Control\Controller;

class SkipSuperglobalUnset extends Controller
{
    public function index()
    {
        unset($_POST['save']);
        return true;
    }
}

?>
