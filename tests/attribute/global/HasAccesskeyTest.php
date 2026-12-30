<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute\global;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\global\HasAccesskey;
use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\global\AccesskeyProvider;
use uiawesome\html\helper\Attributes;
use UnitEnum;

/**
 * Unit tests for the {@see HasAccesskey} trait managing the `accesskey` global HTML attribute.
 *
 * {@see AccesskeyProvider} for test case data providers.
 */
#[Group('global')]
final class HasAccesskeyTest extends TestCase
{
    public function testReturnEmptyWhenAccesskeyAttributeNotSet(): void
    {
        $instance = new class {
            use HasAccesskey;
            use HasAttributes;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingAccesskeyAttribute(): void
    {
        $instance = new class {
            use HasAccesskey;
            use HasAttributes;
        };

        self::assertNotSame(
            $instance,
            $instance->accesskey(''),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(AccesskeyProvider::class, 'values')]
    public function testSetAccesskeyAttributeValue(
        string|Stringable|UnitEnum|null $accesskey,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttribute,
        string $message,
    ): void {
        $instance = new class {
            use HasAccesskey;
            use HasAttributes;
        };

        $instance = $instance->attributes($attributes)->accesskey($accesskey);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(GlobalAttribute::ACCESSKEY),
            $message,
        );
        self::assertSame(
            $expectedRenderAttribute,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingAccesskey(): void
    {
        $instance = new class {
            use HasAccesskey;
            use HasAttributes;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                'save',
                GlobalAttribute::ACCESSKEY->value,
                'unique single characters separated by spaces',
            ),
        );

        $instance->accesskey('save');
    }
}
