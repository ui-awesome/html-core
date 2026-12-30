<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

use PHPForge\Support\EnumDataProvider;
use Stringable;
use uiawesome\html\core\attribute\values\{ElementAttribute, HttpEquiv};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\HasHttpEquivTest} test cases.
 */
final class HttpEquivProvider
{
    /**
     * @phpstan-return array<
     *   string,
     *   array{string|Stringable|UnitEnum|null, mixed[], string|Stringable|UnitEnum|null, string, string}
     * >
     */
    public static function values(): array
    {
        $enumCases = EnumDataProvider::attributeCases(HttpEquiv::class, ElementAttribute::HTTP_EQUIV);

        $stringable = new class implements Stringable {
            public function __toString(): string
            {
                return 'content-type';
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
                'refresh',
                ['http-equiv' => 'content-type'],
                'refresh',
                ' http-equiv="refresh"',
                "Should return new 'http-equiv' after replacing the existing 'http-equiv' attribute.",
            ],
            'string' => [
                'content-type',
                [],
                'content-type',
                ' http-equiv="content-type"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                $stringable,
                [],
                $stringable,
                ' http-equiv="content-type"',
                'Should return the attribute value after setting it with a Stringable instance.',
            ],
            'unset with null' => [
                null,
                ['http-equiv' => 'refresh'],
                null,
                '',
                "Should unset the 'http-equiv' attribute when 'null' is provided after a value.",
            ],
        ];

        return [
            ...$staticCase,
            ...$enumCases,
        ];
    }
}
