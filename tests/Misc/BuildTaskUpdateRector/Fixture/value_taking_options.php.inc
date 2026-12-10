<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\BuildTaskUpdateRector\Fixture;

use SilverStripe\Dev\BuildTask;

class ValueTakingOptionsTask extends BuildTask
{
    public function run($request)
    {
        if (!$request->getVar('run')) {
            return;
        }
        $limit = (int) $request->getVar('limit');
        $query = $request->getVar('query');
        if ($query) {
            echo "Filtered";
        }
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\BuildTaskUpdateRector\Fixture;

use SilverStripe\Dev\BuildTask;

class ValueTakingOptionsTask extends BuildTask
{
    protected function execute(\Symfony\Component\Console\Input\InputInterface $input, \SilverStripe\PolyExecution\PolyOutput $output): int
    {
        if (!$input->getOption('run')) {
            return \Symfony\Component\Console\Command\Command::SUCCESS;
        }
        $limit = (int) $input->getOption('limit');
        $query = $input->getOption('query');
        if ($query) {
            $output->writeln('Filtered');
        }
        return \Symfony\Component\Console\Command\Command::SUCCESS;
    }
    public function getOptions(): array
    {
        return [new \Symfony\Component\Console\Input\InputOption('run', null, \Symfony\Component\Console\Input\InputOption::VALUE_NONE, 'do something specific'), new \Symfony\Component\Console\Input\InputOption('limit', null, \Symfony\Component\Console\Input\InputOption::VALUE_OPTIONAL, 'do something specific'), new \Symfony\Component\Console\Input\InputOption('query', null, \Symfony\Component\Console\Input\InputOption::VALUE_OPTIONAL, 'do something specific')];
    }
}
?>
