<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\SSViewerToTemplateEngineRector\Fixture;

use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\View\SSViewer;
use SilverStripe\View\ViewableData;

final class TypedReturnRenderWithFromString
{
    public function html(ViewableData $record, string $template): DBHTMLText
    {
        return $record->renderWith(SSViewer::fromString($template));
    }

    public function text(ViewableData $record, string $template): string
    {
        return $record->renderWith(SSViewer::fromString($template));
    }

    public function closure(ViewableData $record, string $template): \Closure
    {
        return fn (): DBHTMLText => $record->renderWith(SSViewer::fromString($template));
    }
}

-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\SSViewerToTemplateEngineRector\Fixture;

use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\View\SSViewer;
use SilverStripe\View\ViewableData;

final class TypedReturnRenderWithFromString
{
    public function html(ViewableData $record, string $template): DBHTMLText
    {
        return \SilverStripe\ORM\FieldType\DBField::create_field('HTMLFragment', \SilverStripe\TemplateEngine\SSTemplateEngine::create()->renderString($template, \SilverStripe\View\ViewLayerData::create($record)));
    }

    public function text(ViewableData $record, string $template): string
    {
        return \SilverStripe\TemplateEngine\SSTemplateEngine::create()->renderString($template, \SilverStripe\View\ViewLayerData::create($record));
    }

    public function closure(ViewableData $record, string $template): \Closure
    {
        return fn (): DBHTMLText => \SilverStripe\ORM\FieldType\DBField::create_field('HTMLFragment', \SilverStripe\TemplateEngine\SSTemplateEngine::create()->renderString($template, \SilverStripe\View\ViewLayerData::create($record)));
    }
}

