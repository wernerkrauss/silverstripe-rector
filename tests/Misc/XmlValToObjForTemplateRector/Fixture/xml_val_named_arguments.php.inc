<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\XmlValToObjForTemplateRector\Fixture;

use SilverStripe\View\ViewableData;

final class XmlValNamedArguments
{
    public function test(ViewableData $data): string
    {
        $title = $data->XML_val(field: 'Title');
        $summary = $data->XML_val(field: 'Summary', arguments: [20], cache: true);
        $intro = $data->XML_val('Intro', cache: true);

        return $title . $summary . $intro;
    }
}

-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\XmlValToObjForTemplateRector\Fixture;

use SilverStripe\View\ViewableData;

final class XmlValNamedArguments
{
    public function test(ViewableData $data): string
    {
        $title = $data->obj(fieldName: 'Title')?->forTemplate() ?? '';
        $summary = $data->obj(fieldName: 'Summary', arguments: [20], cache: true)?->forTemplate() ?? '';
        $intro = $data->obj('Intro', cache: true)?->forTemplate() ?? '';

        return $title . $summary . $intro;
    }
}

