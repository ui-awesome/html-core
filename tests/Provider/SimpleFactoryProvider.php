<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Tests\Provider;

use ArgumentCountError;
use Error;
use LogicException;
use ReflectionException;
use stdClass;
use Throwable;
use TypeError;
use UIAwesome\Html\Contracts\RenderableInterface;
use UIAwesome\Html\Core\Base\BaseTag;
use UIAwesome\Html\Core\Config\Call;
use UIAwesome\Html\Core\Exception\Message;
use UIAwesome\Html\Core\Factory\SimpleFactory;
use UIAwesome\Html\Core\Tests\Support\Stub\PrivateConstructorComponent;
use UIAwesome\Html\Interop\Inline;
use UIAwesome\Html\Mixin\HasAttributes;

/**
 * Data provider for {@see \UIAwesome\Html\Core\Tests\Factory\SimpleFactoryTest} test cases.
 */
final class SimpleFactoryProvider
{
    /**
     * Names that do not resolve to a concrete tag class, with the exception class and message the factory throws.
     *
     * @phpstan-return array<string, array{string, class-string<Throwable>, string}>
     */
    public static function classesNotConcreteTags(): array
    {
        return [
            'class not extending the tag class' => [
                stdClass::class,
                TypeError::class,
                SimpleFactory::class . '::create(): Return value must be of type ' . BaseTag::class
                . ', stdClass returned',
            ],
            'constructor with required arguments' => [
                Call::class,
                ArgumentCountError::class,
                'Too few arguments to function ' . Call::class . '::__construct(), 0 passed and exactly 1 expected',
            ],
            'enum' => [
                Inline::class,
                Error::class,
                'Cannot instantiate enum ' . Inline::class,
            ],
            'interface' => [
                RenderableInterface::class,
                LogicException::class,
                Message::CANNOT_INSTANTIATE_ABSTRACT_CLASS->getMessage(RenderableInterface::class),
            ],
            'missing class' => [
                'UIAwesome\Html\Core\Tests\Support\Stub\MissingComponent',
                ReflectionException::class,
                'Class "UIAwesome\Html\Core\Tests\Support\Stub\MissingComponent" does not exist',
            ],
            'non-public constructor' => [
                PrivateConstructorComponent::class,
                ReflectionException::class,
                'Access to non-public constructor of class ' . PrivateConstructorComponent::class,
            ],
            'trait' => [
                HasAttributes::class,
                Error::class,
                'Cannot instantiate trait ' . HasAttributes::class,
            ],
        ];
    }

    /**
     * Method keys of {@see \UIAwesome\Html\Core\Tests\Support\Stub\TagInline} whose public instance method does not
     * return the tag, with the arguments to pass and the expected returned type.
     *
     * @phpstan-return array<string, array{string, list<string>, string}>
     */
    public static function methodsNotReturningTag(): array
    {
        return [
            'array' => [
                'getAttributes',
                [],
                'array',
            ],
            'bool' => [
                'getPrefixTag',
                [],
                'bool',
            ],
            'null' => [
                'getAttribute',
                ['undefined'],
                'null',
            ],
            'string' => [
                'render',
                [],
                'string',
            ],
        ];
    }

    /**
     * Method names of {@see \UIAwesome\Html\Core\Tests\Support\Stub\TagInline} that are not public instance methods.
     *
     * @phpstan-return array<string, array{string}>
     */
    public static function nonPublicInstanceMethods(): array
    {
        return [
            'private method' => ['renderTag'],
            'protected method' => ['run'],
            'public static method' => ['tag'],
        ];
    }
}
