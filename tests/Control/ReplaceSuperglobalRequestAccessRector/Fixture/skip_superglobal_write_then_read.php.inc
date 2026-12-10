<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRector\Fixture;

use SilverStripe\Control\Controller;

class SkipSuperglobalWriteThenRead extends Controller
{
    public function index()
    {
        $_GET['page'] = '2';
        return $_GET['page'];
    }
}

?>
