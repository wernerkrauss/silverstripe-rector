<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\XmlValToObjForTemplateRector\Fixture;

use SilverStripe\View\ViewableData;

final class XmlValMissingField
{
    public function test(ViewableData $data): bool
    {
        // 5.4: obj() casts a missing field to an empty DBField, so XML_val() returns ''.
        // 6.0: obj() returns null for a field without backing, so the result must still be ''.
        $value = $data->XML_val('MissingField');

        return $data->XML_val('MissingField') === '';
    }
}

-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\XmlValToObjForTemplateRector\Fixture;

use SilverStripe\View\ViewableData;

final class XmlValMissingField
{
    public function test(ViewableData $data): bool
    {
        // 5.4: obj() casts a missing field to an empty DBField, so XML_val() returns ''.
        // 6.0: obj() returns null for a field without backing, so the result must still be ''.
        $value = $data->obj('MissingField')?->forTemplate() ?? '';

        return ($data->obj('MissingField')?->forTemplate() ?? '') === '';
    }
}

