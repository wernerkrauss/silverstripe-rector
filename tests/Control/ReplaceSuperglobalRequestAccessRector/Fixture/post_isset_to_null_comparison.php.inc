<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRector\Fixture;

use SilverStripe\Control\Controller;

class PostIssetToNullComparison extends Controller
{
    public function save()
    {
        if (isset($_POST['save'])) {
            return 'saved';
        }

        return 'not saved';
    }
}

?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRector\Fixture;

use SilverStripe\Control\Controller;

class PostIssetToNullComparison extends Controller
{
    public function save()
    {
        if ($this->getRequest()->postVar('save') !== null) {
            return 'saved';
        }

        return 'not saved';
    }
}

?>
