<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe54To60\Fixture;

use SilverStripe\View\SSViewer;
use SilverStripe\View\ViewableData;

class UpgradePathSSViewerTemplateEngine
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

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe54To60\Fixture;

use SilverStripe\Model\ModelData;
use SilverStripe\TemplateEngine\SSTemplateEngine;
use SilverStripe\View\ViewLayerData;
class UpgradePathSSViewerTemplateEngine
{
    public function test(ModelData $record, string $template): bool
    {
        $html = SSTemplateEngine::create()->renderString($template, ViewLayerData::create($record));
        return SSTemplateEngine::create()->hasTemplate(['Page']);
    }
}
?>
