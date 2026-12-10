<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\Misc;

use Netwerkstatt\SilverstripeRector\Rector\Misc\BuildTaskUpdateRector\BareReturnToSuccessVisitor;
use Netwerkstatt\SilverstripeRector\Rector\Misc\BuildTaskUpdateRector\RequestToInputOptionVisitor;
use PhpParser\Modifiers;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\ArrayItem;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Param;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Return_;
use PhpParser\Node\VarLikeIdentifier;
use PhpParser\NodeTraverser;
use PHPStan\Type\ObjectType;
use Rector\BetterPhpDocParser\PhpDocInfo\PhpDocInfoFactory;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

/**
 * @see \Netwerkstatt\SilverstripeRector\Tests\Misc\BuildTaskUpdateRector\BuildTaskUpdateRectorTest
 */
final class BuildTaskUpdateRector extends AbstractRector implements DocumentedRuleInterface
{
    /**
     * @var PhpDocInfoFactory
     */
    protected $phpDocInfoFactory;

    public function __construct(PhpDocInfoFactory $phpDocInfoFactory)
    {
        $this->phpDocInfoFactory = $phpDocInfoFactory;
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Silverstripe 6.0: Updates Silverstripe BuildTask from v5 to v6',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
use SilverStripe\Dev\BuildTask;

class MyTask extends BuildTask
{
    protected $title = 'My Task';

    public function run($request)
    {
        echo "Running task";
    }
}
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
use SilverStripe\Dev\BuildTask;
use Symfony\Component\Console\Input\InputInterface;
use SilverStripe\PolyExecution\PolyOutput;

class MyTask extends BuildTask
{
    protected string $title = 'My Task';

    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        $output->writeln('Running task');
        return \Symfony\Component\Console\Command\Command::SUCCESS;
    }
}
CODE_SAMPLE
                )
            ]
        );
    }

    public function getNodeTypes(): array
    {
        return [Class_::class];
    }

    /**
     * @param Class_ $node
     */
    public function refactor(Node $node): ?Node
    {
        if (!$this->isObjectType($node, new ObjectType(\SilverStripe\Dev\BuildTask::class)) &&
            ($node->extends === null || (
                !$this->isName($node->extends, \SilverStripe\Dev\BuildTask::class) &&
                !$this->isName($node->extends, 'BuildTask')
            ))
        ) {
            return null;
        }

        $hasChanged = false;

        foreach ($node->getProperties() as $property) {
            if ($this->isName($property, 'segment')) {
                $property->props[0]->name = new VarLikeIdentifier('commandName');
                $property->type = new Identifier('string');
                $property->flags = Modifiers::PROTECTED | Modifiers::STATIC;
                $hasChanged = true;
            }

            if ($this->isName($property, 'title')) {
                $property->type = new Identifier('string');
                $property->flags = Modifiers::PROTECTED;
                $hasChanged = true;
            }

            if ($this->isName($property, 'description')) {
                $property->type = new Identifier('string');
                $property->flags = Modifiers::PROTECTED | Modifiers::STATIC;
                $hasChanged = true;
            }
        }

        $runMethod = $node->getMethod('run');
        if ($runMethod instanceof ClassMethod && $node->getMethod('execute') === null) {
            $runMethod->name = new Identifier('execute');
            $runMethod->flags = Modifiers::PROTECTED;
            $runMethod->returnType = new Identifier('int');

            $inputVarName = 'input';
            $outputVarName = 'output';
            // Remember run()'s own parameter name, so closures can stop capturing it
            $requestVarName = null;
            if (isset($runMethod->params[0]) && $runMethod->params[0]->var instanceof Variable
                && is_string($runMethod->params[0]->var->name)
            ) {
                $requestVarName = $runMethod->params[0]->var->name;
            }

            $runMethod->params = [
                new Param(
                    new Variable($inputVarName),
                    null,
                    new FullyQualified('Symfony\Component\Console\Input\InputInterface')
                ),
                new Param(
                    new Variable($outputVarName),
                    null,
                    new FullyQualified('SilverStripe\PolyExecution\PolyOutput')
                ),
            ];

            $visitor = new RequestToInputOptionVisitor($inputVarName, $outputVarName, $requestVarName);
            $traverser = new NodeTraverser();
            $traverser->addVisitor($visitor);
            /** @var Node\Stmt[] $stmts */
            $stmts = (array)$traverser->traverse((array)$runMethod->stmts);

            // execute() has an int return type, so a bare "return;" from run() would not compile.
            // Separate traverser: this visitor skips closures, which must not stop the visitor above.
            $returnTraverser = new NodeTraverser();
            $returnTraverser->addVisitor(new BareReturnToSuccessVisitor());
            /** @var Node\Stmt[] $stmts */
            $stmts = (array)$returnTraverser->traverse($stmts);
            $runMethod->stmts = $stmts;

            // Don't add an unreachable second return if the body already ends with one
            $lastStmt = $runMethod->stmts === [] ? null : $runMethod->stmts[array_key_last($runMethod->stmts)];
            if (!$lastStmt instanceof Return_) {
                $runMethod->stmts[] = new Return_(
                    $this->nodeFactory->createClassConstFetch('Symfony\Component\Console\Command\Command', 'SUCCESS')
                );
            }

            $options = $visitor->getOptions();
            if ($options !== []) {
                $node->stmts[] = $this->createGetOptionsMethod($options, $visitor);
            }

            $hasChanged = true;
        }

        return $hasChanged ? $node : null;
    }

    /**
     * @param string[] $options
     */
    private function createGetOptionsMethod(array $options, RequestToInputOptionVisitor $visitor): ClassMethod
    {
        $inputOptionClass = 'Symfony\Component\Console\Input\InputOption';
        $optionNodes = [];

        foreach ($options as $option) {
            // Vars only used as a condition (e.g. ?run=1) become flags; anything whose value is used
            // (e.g. ?limit=10) has to accept a value, otherwise getOption() would only ever return a bool
            $mode = $visitor->isFlagOption($option) ? 'VALUE_NONE' : 'VALUE_OPTIONAL';
            $optionNodes[] = new ArrayItem(
                new New_(
                    new FullyQualified($inputOptionClass),
                    [
                        new Arg(new String_($option)),
                        new Arg($this->nodeFactory->createNull()),
                        new Arg($this->nodeFactory->createClassConstFetch($inputOptionClass, $mode)),
                        new Arg(new String_('do something specific')), // Default description as in issue
                    ]
                )
            );
        }

        $method = new ClassMethod('getOptions');
        $method->flags = Modifiers::PUBLIC;
        $method->returnType = new Identifier('array');
        $method->stmts = [
            new Return_(new Array_($optionNodes))
        ];

        return $method;
    }
}
