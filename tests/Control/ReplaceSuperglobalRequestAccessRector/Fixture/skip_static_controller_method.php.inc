<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRector\Fixture;

use SilverStripe\Control\Controller;

class SkipStaticControllerMethod extends Controller
{
    public static function page()
    {
        return $_GET['page'] ?? '1';
    }
}

?>
