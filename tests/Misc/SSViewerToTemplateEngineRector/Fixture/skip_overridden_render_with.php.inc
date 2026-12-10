<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\SSViewerToTemplateEngineRector\Fixture;

use SilverStripe\View\SSViewer;
use SilverStripe\View\ViewableData;

class OverridingRenderWith extends ViewableData
{
    public function renderWith($template, $customFields = null)
    {
        return 'custom';
    }
}

final class SkipOverriddenRenderWith
{
    public function test(OverridingRenderWith $record): void
    {
        $result = $record->renderWith(SSViewer::fromString('x'));
    }
}
