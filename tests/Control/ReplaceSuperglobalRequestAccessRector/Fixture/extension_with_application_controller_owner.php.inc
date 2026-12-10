<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRector\Fixture;

use SilverStripe\Control\Controller;
use SilverStripe\Core\Extension;

class AppController extends Controller
{
}

class ExtensionWithApplicationControllerOwner extends Extension
{
    /**
     * @var AppController
     */
    protected $owner;

    public function doSomething()
    {
        return $_GET['page'];
    }
}

?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRector\Fixture;

use SilverStripe\Control\Controller;
use SilverStripe\Core\Extension;

class AppController extends Controller
{
}

class ExtensionWithApplicationControllerOwner extends Extension
{
    /**
     * @var AppController
     */
    protected $owner;

    public function doSomething()
    {
        return $this->getOwner()->getRequest()->getVar('page');
    }
}

?>
