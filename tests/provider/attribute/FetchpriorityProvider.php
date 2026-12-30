<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

use PHPForge\Support\EnumDataProvider;
use uiawesome\html\core\attribute\values\{Attribute, Fetchpriority};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\HasFetchpriorityTest} test cases.
 */
final class FetchpriorityProvider
{
    /**
     * @phpstan-return array<string, array{string|UnitEnum|null, mixed[], string|UnitEnum|null, string, string}>
     */
    public static function values(): array
    {
        $enumCases = EnumDataProvider::attributeCases(Fetchpriority::class, Attribute::FETCHPRIORITY);

        $staticCase = [
            'null' => [
                null,
                [],
                null,
                '',
                "Should return an empty string when the attribute is set to 'null'.",
            ],
            'replace existing' => [
                'high',
                ['fetchpriority' => 'low'],
                'high',
                ' fetchpriority="high"',
                "Should return new 'fetchpriority' after replacing the existing 'fetchpriority' attribute.",
            ],
            'string' => [
                'high',
                [],
                'high',
                ' fetchpriority="high"',
                'Should return the attribute value after setting it.',
            ],
            'unset with null' => [
                null,
                ['fetchpriority' => 'high'],
                null,
                '',
                "Should unset the 'fetchpriority' attribute when 'null' is provided after a value.",
            ],
        ];

        return [
            ...$staticCase,
            ...$enumCases,
        ];
    }
}
