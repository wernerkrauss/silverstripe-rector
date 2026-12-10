<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRector\Fixture;

use SilverStripe\Control\HTTPRequest;
use SilverStripe\Control\RequestHandler;

class HandleRequestUsesRequestParameter extends RequestHandler
{
    public function handleRequest(HTTPRequest $request)
    {
        $page = $_GET['page'] ?? '1';
        return parent::handleRequest($request);
    }
}

?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Control\ReplaceSuperglobalRequestAccessRector\Fixture;

use SilverStripe\Control\HTTPRequest;
use SilverStripe\Control\RequestHandler;

class HandleRequestUsesRequestParameter extends RequestHandler
{
    public function handleRequest(HTTPRequest $request)
    {
        $page = $request->getVar('page') ?? '1';
        return parent::handleRequest($request);
    }
}

?>
