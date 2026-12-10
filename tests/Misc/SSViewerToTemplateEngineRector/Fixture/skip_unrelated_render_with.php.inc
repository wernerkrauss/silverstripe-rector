<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\SSViewerToTemplateEngineRector\Fixture;

use SilverStripe\View\SSViewer;

final class CustomRenderer
{
    public function renderWith(SSViewer $viewer): int
    {
        return 7;
    }
}

final class SkipUnrelatedRenderWith
{
    public function test(CustomRenderer $renderer, $untyped): void
    {
        $result = $renderer->renderWith(SSViewer::fromString('x'));
        $result = $untyped->renderWith(SSViewer::fromString('x'));
    }
}
