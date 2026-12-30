<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\HasIntegrity;
use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\IntegrityProvider;
use uiawesome\html\helper\Attributes;
use UnitEnum;

/**
 * Unit tests for the {@see HasIntegrity} trait managing the `integrity` HTML attribute.
 *
 * {@see IntegrityProvider} for test case data providers.
 */
#[Group('attribute')]
final class HasIntegrityTest extends TestCase
{
    public function testReturnEmptyWhenIntegrityAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasIntegrity;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingIntegrityAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasIntegrity;
        };

        self::assertNotSame(
            $instance,
            $instance->integrity(''),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(IntegrityProvider::class, 'values')]
    public function testSetIntegrityAttributeValue(
        string|Stringable|UnitEnum|null $integrity,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttributes,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasIntegrity;
        };

        $instance = $instance->attributes($attributes)->integrity($integrity);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(Attribute::INTEGRITY),
            $message,
        );
        self::assertSame(
            $expectedRenderAttributes,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingIntegrity(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasIntegrity;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                'md5-abc',
                Attribute::INTEGRITY->value,
                'sha256, sha384 or sha512 digests in base64 separated by spaces',
            ),
        );

        $instance->integrity('md5-abc');
    }
}
