<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

use PHPForge\Support\EnumDataProvider;
use Stringable;
use uiawesome\html\core\attribute\values\{Attribute, Type};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\HasTypeTest} test cases.
 */
final class TypeProvider
{
    /**
     * @phpstan-return array<
     *   string,
     *   array{string|Stringable|UnitEnum|null, mixed[], string|Stringable|UnitEnum|null, string, string}
     * >
     */
    public static function values(): array
    {
        $enumCases = EnumDataProvider::attributeCases(Type::class, Attribute::TYPE);

        $stringable = new class implements Stringable {
            public function __toString(): string
            {
                return 'checkbox';
            }
        };

        $staticCases = [
            'null' => [
                null,
                [],
                null,
                '',
                "Should return an empty string when the attribute is set to 'null'.",
            ],
            'replace existing' => [
                'email',
                ['type' => 'text'],
                'email',
                ' type="email"',
                "Should return new 'type' after replacing the existing 'type' attribute.",
            ],
            'string' => [
                'text',
                [],
                'text',
                ' type="text"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                $stringable,
                [],
                $stringable,
                ' type="checkbox"',
                'Should return the attribute value after setting it with a Stringable instance.',
            ],
            'unset with null' => [
                null,
                ['type' => 'text'],
                null,
                '',
                "Should unset the 'type' attribute when 'null' is provided after a value.",
            ],
        ];

        return [
            ...$staticCases,
            ...$enumCases,
        ];
    }
}
