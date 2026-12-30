<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

use PHPForge\Support\EnumDataProvider;
use Stringable;
use uiawesome\html\core\attribute\values\{Attribute, Referrerpolicy};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\HasReferrerpolicyTest} test cases.
 */
final class ReferrerpolicyProvider
{
    /**
     * @phpstan-return array<
     *   string,
     *   array{string|Stringable|UnitEnum|null, mixed[], string|Stringable|UnitEnum|null, string, string}
     * >
     */
    public static function values(): array
    {
        $enumCases = EnumDataProvider::attributeCases(Referrerpolicy::class, Attribute::REFERRERPOLICY);

        $stringable = new class implements Stringable {
            public function __toString(): string
            {
                return 'strict-origin-when-cross-origin';
            }
        };

        $staticCase = [
            'null' => [
                null,
                [],
                null,
                '',
                "Should return an empty string when the attribute is set to 'null'.",
            ],
            'replace existing' => [
                'no-referrer',
                ['referrerpolicy' => 'origin'],
                'no-referrer',
                ' referrerpolicy="no-referrer"',
                "Should return new 'referrerpolicy' after replacing the existing 'referrerpolicy' attribute.",
            ],
            'string' => [
                'strict-origin-when-cross-origin',
                [],
                'strict-origin-when-cross-origin',
                ' referrerpolicy="strict-origin-when-cross-origin"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                $stringable,
                [],
                $stringable,
                ' referrerpolicy="strict-origin-when-cross-origin"',
                'Should return the attribute value after setting it with a Stringable instance.',
            ],
            'unset with null' => [
                null,
                ['referrerpolicy' => 'no-referrer'],
                null,
                '',
                "Should unset the 'referrerpolicy' attribute when 'null' is provided after a value.",
            ],
        ];

        return [
            ...$staticCase,
            ...$enumCases,
        ];
    }
}
