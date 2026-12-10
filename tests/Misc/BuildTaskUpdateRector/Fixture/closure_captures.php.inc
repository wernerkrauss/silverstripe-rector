<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\BuildTaskUpdateRector\Fixture;

use SilverStripe\Dev\BuildTask;

class ClosureCapturesTask extends BuildTask
{
    public function run($request)
    {
        $prefix = 'Item ';
        $items = array_map(function ($item) use ($request, $prefix) {
            if ($request->getVar('dry-run')) {
                echo "Processing item";
            }
            return $prefix . $item;
        }, [1]);
        $nested = function () use ($request) {
            return array_map(function ($item) use ($request) {
                return $request->getVar('verbose') ? $item : null;
            }, [1]);
        };
        $arrow = fn ($item) => $request->getVar('mode') . $item;
    }
}
?>
-----
<?php

namespace Netwerkstatt\SilverstripeRector\Tests\Misc\BuildTaskUpdateRector\Fixture;

use SilverStripe\Dev\BuildTask;

class ClosureCapturesTask extends BuildTask
{
    protected function execute(\Symfony\Component\Console\Input\InputInterface $input, \SilverStripe\PolyExecution\PolyOutput $output): int
    {
        $prefix = 'Item ';
        $items = array_map(function ($item) use ($prefix, $input, $output) {
            if ($input->getOption('dry-run')) {
                $output->writeln('Processing item');
            }
            return $prefix . $item;
        }, [1]);
        $nested = function () use ($input) {
            return array_map(function ($item) use ($input) {
                return $input->getOption('verbose') ? $item : null;
            }, [1]);
        };
        $arrow = fn ($item) => $input->getOption('mode') . $item;
        return \Symfony\Component\Console\Command\Command::SUCCESS;
    }
    public function getOptions(): array
    {
        return [new \Symfony\Component\Console\Input\InputOption('dry-run', null, \Symfony\Component\Console\Input\InputOption::VALUE_NONE, 'do something specific'), new \Symfony\Component\Console\Input\InputOption('verbose', null, \Symfony\Component\Console\Input\InputOption::VALUE_NONE, 'do something specific'), new \Symfony\Component\Console\Input\InputOption('mode', null, \Symfony\Component\Console\Input\InputOption::VALUE_OPTIONAL, 'do something specific')];
    }
}
?>
