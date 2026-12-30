<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use Closure;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\tests\provider\attribute\EmptyValueProvider;
use uiawesome\html\core\tests\support\stub\TagWithAttributes;

/**
 * Unit tests for the setters that receive an empty string.
 *
 * {@see EmptyValueProvider} for test case data providers.
 */
#[Group('attribute')]
final class EmptyValueTest extends TestCase
{
    /**
     * @phpstan-param Closure(TagWithAttributes): TagWithAttributes $configure
     */
    #[DataProviderExternal(EmptyValueProvider::class, 'accepted')]
    public function testRenderEmptyValue(Closure $configure, string $expected): void
    {
        self::assertSame(
            $expected,
            $configure(TagWithAttributes::tag())->render(),
            'Empty value must render only where it has a meaning.',
        );
    }

    /**
     * @phpstan-param Closure(TagWithAttributes): TagWithAttributes $configure
     */
    #[DataProviderExternal(EmptyValueProvider::class, 'rejected')]
    public function testThrowInvalidArgumentExceptionForEmptyValue(Closure $configure, string $attribute): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageMatches(
            "/^(?:Invalid value|Value) '' .* '{$attribute}'[.:]/",
        );

        $configure(TagWithAttributes::tag());
    }
}
