<?php

namespace Netwerkstatt\SilverstripeRector\Tests\ORM\OrderByRandToShuffleRector\Fixture;

use SilverStripe\ORM\ArrayList;

class LocalList extends ArrayList
{
    public function orderBy(string $expression): string
    {
        return 'project result';
    }
}

class SkipArrayListCustomOrderBy
{
    public function bar(LocalList $custom)
    {
        return $custom->orderBy('RAND()');
    }
}

?>
