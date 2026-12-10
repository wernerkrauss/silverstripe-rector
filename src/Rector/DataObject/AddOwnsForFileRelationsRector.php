<?php

declare(strict_types=1);

namespace Netwerkstatt\SilverstripeRector\Rector\DataObject;

use PhpParser\Builder\Property as PropertyBuilder;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\ArrayItem;
use PhpParser\Node\Expr\BinaryOp\Concat;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassConst;
use PhpParser\Node\Stmt\Property;
use PhpParser\Node\Stmt\PropertyProperty;
use PHPStan\Type\ObjectType;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\CodeSample\ConfiguredCodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;
use SilverStripe\Assets\File;
use SilverStripe\Assets\Image;
use SilverStripe\ORM\DataObject;

/**
 * @see \Netwerkstatt\SilverstripeRector\Tests\DataObject\AddOwnsForFileRelationsRector\AddOwnsForFileRelationsRectorTest
 * @see \Netwerkstatt\SilverstripeRector\Tests\DataObject\AddOwnsForFileRelationsRectorWithConfig\AddOwnsForFileRelationsRectorWithConfigTest
 */
final class AddOwnsForFileRelationsRector extends AbstractRector implements
    ConfigurableRectorInterface,
    DocumentedRuleInterface
{
    public const EXCLUDE_CLASSES = 'exclude_classes';

    public const ADDITIONAL_OWNED_CLASSES = 'additional_owned_classes';

    public const EXCLUDE_RELATIONS = 'exclude_relations';

    private const RELATION_PROPERTIES = ['has_one', 'has_many', 'many_many'];

    /**
     * @var array<class-string>
     */
    private array $excludeClasses = [];

    /**
     * @var array<class-string>
     */
    private array $additionalOwnedClasses = [];

    /**
     * @var string[]
     */
    private array $excludeRelations = [];

    /**
     * @param array<string, mixed> $configuration
     */
    public function configure(array $configuration): void
    {
        $this->excludeClasses = (array) ($configuration[self::EXCLUDE_CLASSES] ?? []);
        $this->additionalOwnedClasses = (array) ($configuration[self::ADDITIONAL_OWNED_CLASSES] ?? []);
        $this->excludeRelations = (array) ($configuration[self::EXCLUDE_RELATIONS] ?? []);
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Code Style: Add missing $owns entries for relations to File and Image declared via '
            . '$has_one, $has_many or $many_many. Owning a File/Image relation makes Silverstripe publish '
            . 'the related file together with the owner; be aware that recursive publishing can publish '
            . 'draft changes to a shared file '
            . '(see https://docs.silverstripe.org/en/4/changelogs/4.0.0/#ownership).',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
use SilverStripe\Assets\Image;
use SilverStripe\ORM\DataObject;

class Product extends DataObject
{
    private static $has_one = [
        'Image' => Image::class,
    ];
}
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
use SilverStripe\Assets\Image;
use SilverStripe\ORM\DataObject;

class Product extends DataObject
{
    private static $has_one = [
        'Image' => Image::class,
    ];

    private static $owns = [
        'Image',
    ];
}
CODE_SAMPLE
                ),
                new ConfiguredCodeSample(
                    <<<'CODE_SAMPLE'
use SilverStripe\ORM\DataObject;

class Product extends DataObject
{
    private static $has_one = [
        'Attachment' => \Vendor\Module\Document::class,
    ];
}
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
use SilverStripe\ORM\DataObject;

class Product extends DataObject
{
    private static $has_one = [
        'Attachment' => \Vendor\Module\Document::class,
    ];

    private static $owns = [
        'Attachment',
    ];
}
CODE_SAMPLE
                    ,
                    [self::ADDITIONAL_OWNED_CLASSES => ['Vendor\\Module\\Document']]
                ),
            ]
        );
    }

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
        if (!$this->isObjectType($node, new ObjectType(DataObject::class))) {
            return null;
        }

        $className = $node->namespacedName !== null ? $node->namespacedName->toString() : '';
        foreach ($this->excludeClasses as $excludeClass) {
            $excludeClass = ltrim($excludeClass, '\\');
            if ($className !== '' && ($className === $excludeClass || $this->isSubclassOf($className, $excludeClass))) {
                return null;
            }
        }

        $ownedRelations = $this->collectOwnedRelations($node);
        if ($ownedRelations === []) {
            return null;
        }

        return $this->addOwnsProperty($node, $ownedRelations);
    }

    /**
     * @return string[]
     */
    private function collectOwnedRelations(Class_ $node): array
    {
        $owned = [];
        foreach (self::RELATION_PROPERTIES as $propertyName) {
            foreach ($this->findPropertyProps($node, $propertyName) as $prop) {
                $default = $prop->default;
                if (!$default instanceof Array_) {
                    continue;
                }

                foreach ($default->items as $item) {
                    if (!$item instanceof ArrayItem || !$item->key instanceof String_) {
                        continue;
                    }

                    $relationName = $item->key->value;
                    if (in_array($relationName, $this->excludeRelations, true)) {
                        continue;
                    }

                    if ($this->isOwnedTarget($item->value)) {
                        $owned[$relationName] = $relationName;
                    }
                }
            }
        }

        return array_values($owned);
    }

    private function isOwnedTarget(Expr $value): bool
    {
        $targetClass = $this->resolveTargetClassName($value);
        if ($targetClass === null || $targetClass === '') {
            return false;
        }

        $targetClass = ltrim($targetClass, '\\');
        if ($this->isSubclassOf($targetClass, File::class) || $this->isSubclassOf($targetClass, Image::class)) {
            return true;
        }

        foreach ($this->additionalOwnedClasses as $ownedClass) {
            $ownedClass = ltrim($ownedClass, '\\');
            if ($targetClass === $ownedClass || $this->isSubclassOf($targetClass, $ownedClass)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Resolves the class name a relation value points to. Supports `File::class`, plain class-name
     * strings, the $has_many inverse notation (`Image::class . '.Product'`) and $has_one array
     * specs (`['class' => File::class]`). Class constants other than `::class` are resolved to
     * their actual value via static type information; unresolvable values yield null.
     */
    private function resolveTargetClassName(Expr $value): ?string
    {
        if ($value instanceof ClassConstFetch) {
            if (strtolower((string) $this->getName($value->name)) === 'class') {
                return $this->getName($value->class);
            }

            return $this->resolveConstantString($value);
        }

        if ($value instanceof String_) {
            return $value->value;
        }

        if ($value instanceof Concat) {
            return $this->resolveTargetClassName($value->left);
        }

        if ($value instanceof Array_) {
            foreach ($value->items as $item) {
                if (!$item instanceof ArrayItem || !$item->key instanceof String_) {
                    continue;
                }

                if ($item->key->value === 'class') {
                    return $this->resolveTargetClassName($item->value);
                }
            }

            return null;
        }

        return null;
    }

    /**
     * @param string[] $ownedRelations
     */
    private function addOwnsProperty(Class_ $node, array $ownedRelations): ?Class_
    {
        $ownsProps = $this->findPropertyProps($node, 'owns');
        if ($ownsProps !== []) {
            $changed = false;
            foreach ($ownsProps as $prop) {
                $default = $prop->default;
                if (!$default instanceof Array_) {
                    continue;
                }

                $existing = [];
                foreach ($default->items as $item) {
                    if (!$item instanceof ArrayItem) {
                        continue;
                    }

                    $value = $this->resolveOwnsItemValue($node, $item->value);
                    if ($value !== null) {
                        $existing[$value] = true;
                    }
                }

                foreach ($ownedRelations as $relationName) {
                    if (isset($existing[$relationName])) {
                        continue;
                    }

                    $default->items[] = new ArrayItem(new String_($relationName));
                    $existing[$relationName] = true;
                    $changed = true;
                }
            }

            return $changed ? $node : null;
        }

        $items = [];
        foreach ($ownedRelations as $relationName) {
            $items[] = new ArrayItem(new String_($relationName));
        }

        $owns = new PropertyBuilder('owns');
        $owns->makePrivate();
        $owns->makeStatic();
        $owns->setDefault(new Array_($items));
        array_unshift($node->stmts, $owns->getNode(), new Stmt\Nop());

        return $node;
    }

    /**
     * Resolves an existing $owns entry to its string value, so entries declared via a class
     * constant (e.g. `self::COVER`) are preserved and not duplicated.
     */
    private function resolveOwnsItemValue(Class_ $node, Expr $value): ?string
    {
        if ($value instanceof String_) {
            return $value->value;
        }

        if ($value instanceof ClassConstFetch) {
            $constantValue = $this->resolveConstantString($value);
            if ($constantValue !== null) {
                return $constantValue;
            }

            return $this->findOwnClassConstantValue($node, $value);
        }

        return null;
    }

    /**
     * Resolves a constant expression to its string value using static type information.
     */
    private function resolveConstantString(Expr $value): ?string
    {
        $constantStrings = $this->getType($value)->getConstantStrings();
        if (count($constantStrings) === 1) {
            return $constantStrings[0]->getValue();
        }

        return null;
    }

    /**
     * Looks up a `self::CONST` / `static::CONST` class constant declared on the analysed class.
     */
    private function findOwnClassConstantValue(Class_ $node, ClassConstFetch $fetch): ?string
    {
        $className = strtolower((string) $this->getName($fetch->class));
        if (!in_array($className, ['self', 'static', 'parent'], true)) {
            return null;
        }

        $constantName = $this->getName($fetch->name);
        if ($constantName === null) {
            return null;
        }

        foreach ($node->stmts as $stmt) {
            if (!$stmt instanceof ClassConst) {
                continue;
            }

            foreach ($stmt->consts as $const) {
                if ($this->getName($const) === $constantName && $const->value instanceof String_) {
                    return $const->value->value;
                }
            }
        }

        return null;
    }

    /**
     * Finds all property hooks with the given name. A grouped declaration
     * (`private static $has_one = [...], $owns = [...];`) holds several props in one statement,
     * so every prop of every property statement is inspected.
     *
     * @return PropertyProperty[]
     */
    private function findPropertyProps(Class_ $node, string $name): array
    {
        $found = [];
        foreach ($node->stmts as $stmt) {
            if (!$stmt instanceof Property) {
                continue;
            }

            foreach ($stmt->props as $prop) {
                if ($this->getName($prop) === $name) {
                    $found[] = $prop;
                }
            }
        }

        return $found;
    }

    /**
     * Checks whether a class is the given ancestor or a subclass of it. Besides runtime
     * reflection this also uses static type information, so analysed classes that are not
     * runtime-autoloadable (e.g. a `MyImage extends Image` declared in the analysed file)
     * are recognised as well.
     */
    private function isSubclassOf(string $className, string $ancestor): bool
    {
        if ($className === $ancestor || is_a($className, $ancestor, true)) {
            return true;
        }

        return (new ObjectType($ancestor))->isSuperTypeOf(new ObjectType($className))->yes();
    }
}
