<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute\global;

use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\global\HasNonce;
use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\global\NonceProvider;
use uiawesome\html\helper\Attributes;
use UnitEnum;

/**
 * Unit tests for the {@see HasNonce} trait managing the `nonce` global HTML attribute.
 *
 * {@see NonceProvider} for test case data providers.
 */
#[Group('global')]
final class HasNonceTest extends TestCase
{
    public function testReturnEmptyWhenNonceAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasNonce;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingNonceAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasNonce;
        };

        self::assertNotSame(
            $instance,
            $instance->nonce(''),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(NonceProvider::class, 'values')]
    public function testSetNonceAttributeValue(
        string|Stringable|UnitEnum|null $nonce,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttribute,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasNonce;
        };

        $instance = $instance->attributes($attributes)->nonce($nonce);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(GlobalAttribute::NONCE),
            $message,
        );
        self::assertSame(
            $expectedRenderAttribute,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }
}
