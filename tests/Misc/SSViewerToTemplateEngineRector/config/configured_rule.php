<?php

declare(strict_types=1);

use Netwerkstatt\SilverstripeRector\Rector\Misc\SSViewerToTemplateEngineRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(SSViewerToTemplateEngineRector::class);
};
