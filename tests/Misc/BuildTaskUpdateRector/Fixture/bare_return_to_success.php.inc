<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\BuildTaskUpdateRector\Fixture;

use SilverStripe\Dev\BuildTask;

class BareReturnToSuccessTask extends BuildTask
{
    public function run($request)
    {
        $callback = function () {
            return;
        };
        if ($callback()) {
            echo "Early exit";
            return;
        }
        echo "Done";
        return;
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\BuildTaskUpdateRector\Fixture;

use SilverStripe\Dev\BuildTask;

class BareReturnToSuccessTask extends BuildTask
{
    protected function execute(\Symfony\Component\Console\Input\InputInterface $input, \SilverStripe\PolyExecution\PolyOutput $output): int
    {
        $callback = function () {
            return;
        };
        if ($callback()) {
            $output->writeln('Early exit');
            return \Symfony\Component\Console\Command\Command::SUCCESS;
        }
        $output->writeln('Done');
        return \Symfony\Component\Console\Command\Command::SUCCESS;
    }
}
?>
