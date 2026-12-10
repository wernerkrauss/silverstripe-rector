<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\ForTemplateReturnTypeRector\Fixture;

use SilverStripe\Model\ModelData;

class AlreadyTypedModel extends ModelData
{
    public function forTemplate(): string
    {
        return 'foo';
    }
}
