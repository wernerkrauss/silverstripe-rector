<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRector\Fixture;

use SilverStripe\Control\Controller;

class SkipStaticClosureInController extends Controller
{
    public function index()
    {
        $callback = static fn () => $_POST['save'] ?? false;
        return $callback();
    }
}

?>
