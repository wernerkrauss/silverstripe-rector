<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\Misc;

use PhpParser\Node;
use PhpParser\Node\Identifier;
use PhpParser\Node\Stmt\Class_;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;
use SilverStripe\Model\ModelData;

/**
 * Silverstripe 6 declares a native string return type on ModelData::forTemplate().
 * Overrides without a return type are a fatal signature error, so add ": string"
 * to forTemplate() in ModelData subclasses that don't declare one yet.
 *
 * @see \Netwerkstatt\SilverstripeRector\Tests\Misc\ForTemplateReturnTypeRector\ForTemplateReturnTypeRectorTest
 */
class ForTemplateReturnTypeRector extends AbstractRector implements DocumentedRuleInterface
{
    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [Class_::class];
    }

    /**
     * @param Class_ $node
     */
    public function refactor(Node $node): ?Node
    {
        // Only touch ModelData subclasses - never assume anything about 3rd party code
        if (!$this->isObjectType($node, new ObjectType(ModelData::class))) {
            return null;
        }

        $changed = false;
        foreach ($node->getMethods() as $classMethod) {
            if (!$this->isName($classMethod, 'forTemplate')) {
                continue;
            }

            // Skip if a return type is already declared
            if ($classMethod->returnType !== null) {
                continue;
            }

            $classMethod->returnType = new Identifier('string');
            $changed = true;
        }

        if (!$changed) {
            return null;
        }

        return $node;
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Add string return type to forTemplate() methods in ModelData subclasses (required since Silverstripe 6)',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
class MyPage extends \SilverStripe\Model\ModelData
{
    public function forTemplate()
    {
        return 'foo';
    }
}
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
class MyPage extends \SilverStripe\Model\ModelData
{
    public function forTemplate(): string
    {
        return 'foo';
    }
}
CODE_SAMPLE
                ),
            ]
        );
    }
}
