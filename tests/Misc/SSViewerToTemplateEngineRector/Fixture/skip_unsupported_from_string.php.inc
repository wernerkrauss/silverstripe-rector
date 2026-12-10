<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\SSViewerToTemplateEngineRector\Fixture;

use SilverStripe\View\SSViewer;
use SilverStripe\View\ViewableData;

final class SkipUnsupportedFromString
{
    public function test(ViewableData $record, string $template): void
    {
        // No model available: must not become a static renderString() call
        $viewer = SSViewer::fromString($template);
        // Extra arguments are not mapped
        $html = $record->renderWith(SSViewer::fromString($template, false));
        $html = $record->renderWith(SSViewer::fromString($template), ['Foo' => 'Bar']);
        $html = $record->renderWith(SSViewer::fromString(cacheTemplate: false, content: $template));
    }
}
