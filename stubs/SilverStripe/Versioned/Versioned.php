<?php

namespace SilverStripe\Versioned;

use SilverStripe\ORM\DataExtension;

if (class_exists('SilverStripe\Versioned\Versioned')) {
    return;
}

// In CMS 5 the publishing API (publishRecursive(), copyVersionToStage()) lives on the extension
// owner (DataObject), not on the extension itself. The deprecated publish()/doPublish() methods
// were extension methods delegating to $this->owner and are intentionally not declared here.
class Versioned extends DataExtension
{
}
