<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRector\Fixture;

use SilverStripe\Control\Controller;

class SkipSuperglobalByRef extends Controller
{
    public function index()
    {
        $page = &$_GET['page'];
        return $page;
    }
}

?>
