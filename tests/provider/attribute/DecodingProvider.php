<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

use PHPForge\Support\EnumDataProvider;
use Stringable;
use uiawesome\html\core\attribute\values\{Decoding, ElementAttribute};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\HasDecodingTest} test cases.
 */
final class DecodingProvider
{
    /**
     * @phpstan-return array<
     *   string,
     *   array{string|Stringable|UnitEnum|null, mixed[], string|Stringable|UnitEnum|null, string, string}
     * >
     */
    public static function values(): array
    {
        $enumCases = EnumDataProvider::attributeCases(Decoding::class, ElementAttribute::DECODING);

        $stringable = new class implements Stringable {
            public function __toString(): string
            {
                return 'async';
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
                'sync',
                ['decoding' => 'async'],
                'sync',
                ' decoding="sync"',
                "Should return new 'decoding' after replacing the existing 'decoding' attribute.",
            ],
            'string' => [
                'async',
                [],
                'async',
                ' decoding="async"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                $stringable,
                [],
                $stringable,
                ' decoding="async"',
                'Should return the attribute value after setting it with a Stringable instance.',
            ],
            'unset with null' => [
                null,
                ['decoding' => 'async'],
                null,
                '',
                "Should unset the 'decoding' attribute when 'null' is provided after a value.",
            ],
        ];

        return [
            ...$staticCase,
            ...$enumCases,
        ];
    }
}
