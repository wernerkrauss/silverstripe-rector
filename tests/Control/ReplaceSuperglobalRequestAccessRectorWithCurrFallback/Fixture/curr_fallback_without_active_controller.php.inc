<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRectorWithCurrFallback\Fixture;

class CurrFallbackWithoutActiveController
{
    public function page()
    {
        $_GET['page'] = '2';
        return $_GET['page'] ?? '1';
    }
}

?>
