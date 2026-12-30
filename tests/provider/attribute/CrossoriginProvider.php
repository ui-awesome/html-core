<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

use PHPForge\Support\EnumDataProvider;
use uiawesome\html\core\attribute\values\{Attribute, Crossorigin};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\HasCrossoriginTest} test cases.
 */
final class CrossoriginProvider
{
    /**
     * @phpstan-return array<string, array{string|UnitEnum|null, mixed[], string|UnitEnum|null, string, string}>
     */
    public static function values(): array
    {
        $enumCases = EnumDataProvider::attributeCases(Crossorigin::class, Attribute::CROSSORIGIN);

        $staticCase = [
            'null' => [
                null,
                [],
                null,
                '',
                "Should return an empty string when the attribute is set to 'null'.",
            ],
            'replace existing' => [
                'anonymous',
                ['crossorigin' => 'use-credentials'],
                'anonymous',
                ' crossorigin="anonymous"',
                "Should return new 'crossorigin' after replacing the existing 'crossorigin' attribute.",
            ],
            'string' => [
                'anonymous',
                [],
                'anonymous',
                ' crossorigin="anonymous"',
                'Should return the attribute value after setting it.',
            ],
            'unset with null' => [
                null,
                ['crossorigin' => 'anonymous'],
                null,
                '',
                "Should unset the 'crossorigin' attribute when 'null' is provided after a value.",
            ],
        ];

        return [
            ...$staticCase,
            ...$enumCases,
        ];
    }
}
