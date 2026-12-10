<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\BuildTaskUpdateRector\Fixture;

use SilverStripe\Dev\BuildTask;

class NumericOptionNameTask extends BuildTask
{
    public function run($request)
    {
        $value = $request->getVar('123');
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\BuildTaskUpdateRector\Fixture;

use SilverStripe\Dev\BuildTask;

class NumericOptionNameTask extends BuildTask
{
    protected function execute(\Symfony\Component\Console\Input\InputInterface $input, \SilverStripe\PolyExecution\PolyOutput $output): int
    {
        $value = $input->getOption('123');
        return \Symfony\Component\Console\Command\Command::SUCCESS;
    }
    public function getOptions(): array
    {
        return [new \Symfony\Component\Console\Input\InputOption('123', null, \Symfony\Component\Console\Input\InputOption::VALUE_OPTIONAL, 'do something specific')];
    }
}
?>
