<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe54\Fixture;

use SilverStripe\View\SSViewer;
use SilverStripe\View\ViewableData;

class SSViewerTemplateEngineKeptUntil60
{
    public function test(ViewableData $record, string $template): bool
    {
        // SSTemplateEngine and ViewLayerData do not exist in 5.4: both calls stay as they are
        $html = $record->renderWith(SSViewer::fromString($template));
        return SSViewer::hasTemplate(['Page']);
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Set\Silverstripe54\Fixture;

use SilverStripe\Model\ModelData;
use SilverStripe\View\SSViewer;

class SSViewerTemplateEngineKeptUntil60
{
    public function test(ModelData $record, string $template): bool
    {
        // SSTemplateEngine and ViewLayerData do not exist in 5.4: both calls stay as they are
        $html = $record->renderWith(SSViewer::fromString($template));
        return SSViewer::hasTemplate(['Page']);
    }
}
?>
