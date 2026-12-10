<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\SSViewerToTemplateEngineRector\Fixture;

use SilverStripe\View\SSViewer;
use SilverStripe\View\ViewableData;

final class NamedArgumentFromString
{
    public function test(ViewableData $record, string $template): void
    {
        $html = $record->renderWith(SSViewer::fromString(content: $template));
        $html = $record->renderWith(template: SSViewer::fromString(content: $template));
    }
}

-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\SSViewerToTemplateEngineRector\Fixture;

use SilverStripe\View\SSViewer;
use SilverStripe\View\ViewableData;

final class NamedArgumentFromString
{
    public function test(ViewableData $record, string $template): void
    {
        $html = \SilverStripe\TemplateEngine\SSTemplateEngine::create()->renderString($template, \SilverStripe\View\ViewLayerData::create($record));
        $html = \SilverStripe\TemplateEngine\SSTemplateEngine::create()->renderString($template, \SilverStripe\View\ViewLayerData::create($record));
    }
}

