<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\DataObject;

use PhpParser\Node;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Arg;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Scalar\String_;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

/**
 * @see \Netwerkstatt\SilverstripeRector\Tests\DataObject\DataObjectStaticMethodsToFluentRector\DataObjectStaticMethodsToFluentRectorTest
 */
final class DataObjectStaticMethodsToFluentRector extends AbstractRector implements DocumentedRuleInterface
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Silverstripe 6.1: Replace DataObject static methods get_by_id(), get_one(), and delete_by_id() ' .
            'with fluent equivalents.',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
DataObject::get_by_id($className, $id);
DataObject::get_one($className, $filter);
DataObject::delete_by_id($className, $id);
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
\SilverStripe\ORM\DataObject::get($className)->setUseCache(true)->byID($id);
\SilverStripe\ORM\DataObject::get($className)->setUseCache(true)->filter($filter)->first();
\SilverStripe\ORM\DataObject::get($className)->setUseCache(true)->byID($id)->delete();
CODE_SAMPLE
                ),
            ]
        );
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [StaticCall::class];
    }

    /**
     * @param StaticCall $node
     */
    public function refactor(Node $node): ?Node
    {
        if (!$this->isObjectType($node->class, new ObjectType(\SilverStripe\ORM\DataObject::class))) {
            return null;
        }

        if ($this->isName($node->name, 'get_by_id')) {
            return $this->refactorGetById($node);
        }

        if ($this->isName($node->name, 'get_one')) {
            return $this->refactorGetOne($node);
        }

        if ($this->isName($node->name, 'delete_by_id')) {
            return $this->refactorDeleteById($node);
        }

        return null;
    }

    private function refactorGetById(StaticCall $node): ?Node
    {
        if ($this->hasNamedArgs($node)) {
            return null;
        }

        $isDataObjectItself = $this->getName($node->class) === \SilverStripe\ORM\DataObject::class;

        // On a subclass the first argument may be the ID directly:
        // Article::get_by_id(42, false) means ID 42 on Article with caching disabled.
        if (!$isDataObjectItself && count($node->args) >= 1 && !$this->isClassNameArg($node->args[0])) {
            $idArg = $node->args[0];
            $cacheArg = $node->args[1] ?? null;
            $getCall = new StaticCall($node->class, 'get');
        } else {
            if (count($node->args) < 2) {
                return null;
            }

            $classNameArg = $node->args[0];
            $idArg = $node->args[1];
            $cacheArg = $node->args[2] ?? null;
            $getCall = new StaticCall($this->createDataObjectName(), 'get', [$classNameArg]);
        }

        $setUseCacheCall = $this->nodeFactory->createMethodCall(
            $getCall,
            'setUseCache',
            [$this->buildCacheArg($cacheArg)]
        );

        return $this->nodeFactory->createMethodCall($setUseCacheCall, 'byID', [$idArg]);
    }

    private function refactorGetOne(StaticCall $node): ?Node
    {
        if ($this->hasNamedArgs($node)) {
            return null;
        }

        // Since CMS 5.0.0 get_one() can be called on a subclass without the class argument
        // (e.g. MyPage::get_one(['Title' => 'x'])). An explicit ::class constant as first
        // argument is still the $callerClass, even on a subclass.
        if ($this->getName($node->class) === \SilverStripe\ORM\DataObject::class) {
            if (count($node->args) < 1) {
                return null;
            }

            $filterArg = $node->args[1] ?? null;
            $cacheArg = $node->args[2] ?? null;
            $sortArg = $node->args[3] ?? null;
            $getClass = $this->createDataObjectName();
            $getArgs = [$node->args[0]];
        } elseif (count($node->args) >= 1 && $this->isClassNameArg($node->args[0])) {
            $filterArg = $node->args[1] ?? null;
            $cacheArg = $node->args[2] ?? null;
            $sortArg = $node->args[3] ?? null;
            $getClass = $node->class;
            $getArgs = [$node->args[0]];
        } else {
            $filterArg = $node->args[0] ?? null;
            $cacheArg = $node->args[1] ?? null;
            $sortArg = $node->args[2] ?? null;
            $getClass = $node->class;
            $getArgs = [];
        }

        $getCall = new StaticCall($getClass, 'get', $getArgs);
        $setUseCacheCall = $this->nodeFactory->createMethodCall(
            $getCall,
            'setUseCache',
            [$this->buildCacheArg($cacheArg)]
        );

        $currentCall = $setUseCacheCall;
        if ($filterArg !== null && !$this->isEmptyString($filterArg->value)) {
            // A string filter is a raw SQL condition and was applied through where()
            $filterMethod = $filterArg->value instanceof String_ ? 'where' : 'filter';
            $currentCall = $this->nodeFactory->createMethodCall($currentCall, $filterMethod, [$filterArg]);
        }

        if ($sortArg !== null && !$this->isEmptyString($sortArg->value)) {
            $currentCall = $this->nodeFactory->createMethodCall($currentCall, 'sort', [$sortArg]);
        }

        return $this->nodeFactory->createMethodCall($currentCall, 'first');
    }

    private function refactorDeleteById(StaticCall $node): ?Node
    {
        if (count($node->args) < 2 || $this->hasNamedArgs($node)) {
            return null;
        }

        $classNameArg = $node->args[0];
        $idArg = $node->args[1];

        $getCall = new StaticCall($this->createDataObjectName(), 'get', [$classNameArg]);
        $setUseCacheCall = $this->nodeFactory->createMethodCall(
            $getCall,
            'setUseCache',
            [new Arg($this->nodeFactory->createTrue())]
        );
        $byIDCall = $this->nodeFactory->createMethodCall($setUseCacheCall, 'byID', [$idArg]);

        return $this->nodeFactory->createMethodCall($byIDCall, 'delete');
    }

    /**
     * Fully qualified name, so the generated call resolves even when the analysed
     * code aliases the import (e.g. "use SilverStripe\ORM\DataObject as Record;").
     */
    private function createDataObjectName(): FullyQualified
    {
        return new FullyQualified(\SilverStripe\ORM\DataObject::class);
    }

    private function isClassNameArg(Arg $arg): bool
    {
        if ($arg->value instanceof ClassConstFetch) {
            return $this->isName($arg->value->name, 'class');
        }

        return $arg->value instanceof String_;
    }

    private function hasNamedArgs(StaticCall $node): bool
    {
        foreach ($node->args as $arg) {
            if ($arg->name !== null) {
                return true;
            }
        }

        return false;
    }

    private function buildCacheArg(?Arg $cacheArg): Arg
    {
        if (!$cacheArg instanceof \PhpParser\Node\Arg) {
            return new Arg($this->nodeFactory->createTrue());
        }

        if ($cacheArg->value instanceof \PhpParser\Node\Expr\ConstFetch) {
            if ($this->isName($cacheArg->value->name, 'true')) {
                return new Arg($this->nodeFactory->createTrue());
            }

            if ($this->isName($cacheArg->value->name, 'false')) {
                return new Arg($this->nodeFactory->createFalse());
            }
        }

        return $cacheArg;
    }

    private function isEmptyString(\PhpParser\Node\Expr $expr): bool
    {
        return $expr instanceof String_ && $expr->value === '';
    }
}
