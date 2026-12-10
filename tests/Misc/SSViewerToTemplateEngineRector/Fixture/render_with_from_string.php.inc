<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\SSViewerToTemplateEngineRector\Fixture;

use SilverStripe\View\SSViewer;
use SilverStripe\View\ViewableData;

final class RenderWithFromString extends ViewableData
{
    public function test(ViewableData $record, string $template): void
    {
        $html = $record->renderWith(SSViewer::fromString('<p>$Title</p>'));
        $html = $this->renderWith(SSViewer::fromString($template));
        $exists = SSViewer::hasTemplate(['Page']);
    }
}

-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\SSViewerToTemplateEngineRector\Fixture;

use SilverStripe\View\SSViewer;
use SilverStripe\View\ViewableData;

final class RenderWithFromString extends ViewableData
{
    public function test(ViewableData $record, string $template): void
    {
        $html = \SilverStripe\TemplateEngine\SSTemplateEngine::create()->renderString('<p>$Title</p>', \SilverStripe\View\ViewLayerData::create($record));
        $html = \SilverStripe\TemplateEngine\SSTemplateEngine::create()->renderString($template, \SilverStripe\View\ViewLayerData::create($this));
        $exists = \SilverStripe\TemplateEngine\SSTemplateEngine::create()->hasTemplate(['Page']);
    }
}

