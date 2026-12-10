<?php

declare(strict_types=1);

use Netwerkstatt\SilverstripeRector\Rector\ORM\ListSortLegacyArrayToMapRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(ListSortLegacyArrayToMapRector::class);
};
