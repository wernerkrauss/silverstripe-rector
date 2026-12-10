<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\SSViewerToTemplateEngineRector\Fixture;

use SilverStripe\View\SSViewer;

final class NamedArgumentHasTemplate
{
    public function test(): bool
    {
        return SSViewer::hasTemplate(templates: ['Page']);
    }
}

-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\SSViewerToTemplateEngineRector\Fixture;

use SilverStripe\View\SSViewer;

final class NamedArgumentHasTemplate
{
    public function test(): bool
    {
        return \SilverStripe\TemplateEngine\SSTemplateEngine::create()->hasTemplate(templateCandidates: ['Page']);
    }
}

