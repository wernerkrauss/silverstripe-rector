<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRectorWithCurrFallback\Fixture;

class CurrFallbackPhp74Downgrade
{
    public function page()
    {
        // Left unchanged: emitting Controller::curr()?->... would not survive the PHP 7.4
        // downgrade set and curr() warns in SS4/SS5 without an active controller
        return $_GET['page'] ?? '1';
    }
}

?>
