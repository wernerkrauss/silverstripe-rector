<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRector\Fixture;

use SilverStripe\Control\Controller;

class SkipIssetMultipleOperands extends Controller
{
    public function index()
    {
        return isset($_GET['page'], $_POST['save']);
    }
}

?>
