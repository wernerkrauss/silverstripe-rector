<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

use SilverStripe\View\SSViewer;
use SilverStripe\View\ViewableData;

class SSViewerTemplateEngine
{
    public function test(ViewableData $record, string $template): bool
    {
        $html = $record->renderWith(SSViewer::fromString($template));
        return SSViewer::hasTemplate(['Page']);
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe60\Fixture;

use SilverStripe\TemplateEngine\SSTemplateEngine;
use SilverStripe\View\ViewLayerData;
use SilverStripe\View\ViewableData;

class SSViewerTemplateEngine
{
    public function test(ViewableData $record, string $template): bool
    {
        $html = SSTemplateEngine::create()->renderString($template, ViewLayerData::create($record));
        return SSTemplateEngine::create()->hasTemplate(['Page']);
    }
}
?>
