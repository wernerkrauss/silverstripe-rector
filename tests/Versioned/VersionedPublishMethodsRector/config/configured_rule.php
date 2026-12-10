<?php

declare(strict_types=1);

use Netwerkstatt\SilverstripeRector\Rector\Versioned\VersionedPublishMethodsRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(VersionedPublishMethodsRector::class);
};
