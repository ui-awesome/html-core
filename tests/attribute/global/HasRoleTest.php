<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute\global;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\global\HasRole;
use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\global\RoleProvider;
use uiawesome\html\helper\Attributes;
use UnitEnum;

/**
 * Unit tests for the {@see HasRole} trait managing the `role` global HTML attribute.
 *
 * {@see RoleProvider} for test case data providers.
 */
#[Group('global')]
final class HasRoleTest extends TestCase
{
    public function testReturnEmptyWhenRoleAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasRole;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingRoleAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasRole;
        };

        self::assertNotSame(
            $instance,
            $instance->role(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(RoleProvider::class, 'values')]
    public function testSetRoleAttributeValue(
        string|Stringable|UnitEnum|null $role,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttribute,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasRole;
        };

        $instance = $instance->attributes($attributes)->role($role);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(GlobalAttribute::ROLE),
            $message,
        );
        self::assertSame(
            $expectedRenderAttribute,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingRole(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasRole;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                'widget',
                GlobalAttribute::ROLE->value,
                'lowercase names of concrete ARIA roles separated by spaces',
            ),
        );

        $instance->role('widget');
    }
}
