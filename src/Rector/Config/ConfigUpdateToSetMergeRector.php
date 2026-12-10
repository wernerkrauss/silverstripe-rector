<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\Config;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name\FullyQualified;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;
use SilverStripe\Core\Config\Config;

/**
 * @see \Netwerkstatt\SilverstripeRector\Tests\Config\ConfigUpdateToSetMergeRector\ConfigUpdateToSetMergeRectorTest
 */
final class ConfigUpdateToSetMergeRector extends AbstractRector implements DocumentedRuleInterface
{
    /**
     * Parameter names of the deprecated Config::update() signature.
     */
    private const UPDATE_PARAM_NAMES = ['class', 'name', 'value'];

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Silverstripe 5.0: Replace deprecated Config::inst()->update() with Config::modify()->set() '
            . 'or Config::modify()->merge(). Proven array values are merged (set() would drop existing keys), '
            . 'proven non-array values are set, ambiguous value types are left unchanged. Named arguments are '
            . 'resolved by name and emitted positionally for the target signature.',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
use SilverStripe\Core\Config\Config;

Config::inst()->update('MyClass', 'my_prop', 'value');
Config::inst()->update('MyClass', 'my_list', ['a' => 'b']);
Config::inst()->update(class: 'MyClass', name: 'flag', value: false);
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
use SilverStripe\Core\Config\Config;

Config::modify()->set('MyClass', 'my_prop', 'value');
Config::modify()->merge('MyClass', 'my_list', ['a' => 'b']);
Config::modify()->set('MyClass', 'flag', false);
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
        return [MethodCall::class];
    }

    /**
     * @param MethodCall $node
     */
    public function refactor(Node $node): ?Node
    {
        if (!$this->isName($node->name, 'update')) {
            return null;
        }

        if (!$this->isConfigInstance($node->var)) {
            return null;
        }

        $args = $this->resolveArgumentsByName($node->args, self::UPDATE_PARAM_NAMES);
        if ($args === null) {
            return null;
        }

        $valueType = $this->getType($args['value']->value);
        if ($valueType->isArray()->yes()) {
            $methodName = 'merge';
        } elseif ($valueType->isArray()->no()) {
            $methodName = 'set';
        } else {
            // Ambiguous value type: set() could drop existing array keys, merge() expects an array.
            return null;
        }

        $node->var = new StaticCall(new FullyQualified(Config::class), 'modify');
        $node->name = new Identifier($methodName);
        // Emit positional arguments: the third parameter of set()/merge() is $data, not $value.
        $node->args = [
            new Arg($args['class']->value),
            new Arg($args['name']->value),
            new Arg($args['value']->value),
        ];
        return $node;
    }

    /**
     * @param Arg[] $args
     * @param string[] $paramNames
     * @return array<string, Arg>|null
     */
    private function resolveArgumentsByName(array $args, array $paramNames): ?array
    {
        if (count($args) !== count($paramNames)) {
            return null;
        }

        $resolved = [];
        $positionalIndex = 0;
        foreach ($args as $arg) {
            if ($arg->name !== null) {
                $name = $arg->name->toString();
                if (!in_array($name, $paramNames, true) || isset($resolved[$name])) {
                    return null;
                }
                $resolved[$name] = $arg;
                continue;
            }

            $resolved[$paramNames[$positionalIndex]] = $arg;
            $positionalIndex++;
        }

        foreach ($paramNames as $paramName) {
            if (!isset($resolved[$paramName])) {
                return null;
            }
        }

        return $resolved;
    }

    private function isConfigInstance(Expr $expr): bool
    {
        if ($expr instanceof StaticCall && $this->isName($expr->name, 'inst')
            && $this->isObjectType($expr->class, new ObjectType(Config::class))
        ) {
            return true;
        }

        return $this->isObjectType($expr, new ObjectType(Config::class));
    }
}
