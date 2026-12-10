<?php

declare(strict_types=1);

use Netwerkstatt\SilverstripeRector\Rector\Misc\ForTemplateReturnTypeRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(ForTemplateReturnTypeRector::class);
};
