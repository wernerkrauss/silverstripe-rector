<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\BuildTaskUpdateRector\Fixture;

use SilverStripe\Dev\BuildTask;

class ShorthandTernaryOptionTask extends BuildTask
{
    public function run($request)
    {
        // The shorthand ternary returns the option value itself when it is truthy
        $locale = $request->getVar('locale') ?: 'en';
        $mode = $request->getVar('verbose') ? 'verbose' : 'quiet';
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\BuildTaskUpdateRector\Fixture;

use SilverStripe\Dev\BuildTask;

class ShorthandTernaryOptionTask extends BuildTask
{
    protected function execute(\Symfony\Component\Console\Input\InputInterface $input, \SilverStripe\PolyExecution\PolyOutput $output): int
    {
        // The shorthand ternary returns the option value itself when it is truthy
        $locale = $input->getOption('locale') ?: 'en';
        $mode = $input->getOption('verbose') ? 'verbose' : 'quiet';
        return \Symfony\Component\Console\Command\Command::SUCCESS;
    }
    public function getOptions(): array
    {
        return [new \Symfony\Component\Console\Input\InputOption('locale', null, \Symfony\Component\Console\Input\InputOption::VALUE_OPTIONAL, 'do something specific'), new \Symfony\Component\Console\Input\InputOption('verbose', null, \Symfony\Component\Console\Input\InputOption::VALUE_NONE, 'do something specific')];
    }
}
?>
