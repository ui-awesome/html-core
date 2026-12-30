<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

use PHPForge\Support\EnumDataProvider;
use Stringable;
use uiawesome\html\core\attribute\values\{Attribute, Rel};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\HasRelTest} test cases.
 */
final class RelProvider
{
    /**
     * @phpstan-return array<
     *   string,
     *   array{string|Stringable|UnitEnum|null, mixed[], string|Stringable|UnitEnum|null, string, string}
     * >
     */
    public static function values(): array
    {
        $enumCases = EnumDataProvider::attributeCases(Rel::class, Attribute::REL);

        $stringable = new class implements Stringable {
            public function __toString(): string
            {
                return 'noopener';
            }
        };

        $staticCase = [
            'empty string' => [
                '',
                [],
                '',
                '',
                'Should omit the attribute with an empty value.',
            ],
            'null' => [
                null,
                [],
                null,
                '',
                "Should return an empty string when the attribute is set to 'null'.",
            ],
            'replace existing' => [
                'noopener',
                ['rel' => 'alternate'],
                'noopener',
                ' rel="noopener"',
                "Should return new 'rel' after replacing the existing 'rel' attribute.",
            ],
            'string' => [
                'noopener',
                [],
                'noopener',
                ' rel="noopener"',
                'Should return the attribute value after setting it.',
            ],
            'string extension' => [
                'webmention',
                [],
                'webmention',
                ' rel="webmention"',
                'Should return the attribute value after setting it.',
            ],
            'string several link types' => [
                'noopener noreferrer',
                [],
                'noopener noreferrer',
                ' rel="noopener noreferrer"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                $stringable,
                [],
                $stringable,
                ' rel="noopener"',
                'Should return the attribute value after setting it with a Stringable instance.',
            ],
            'unset with null' => [
                null,
                ['rel' => 'noopener'],
                null,
                '',
                "Should unset the 'rel' attribute when 'null' is provided after a value.",
            ],
        ];

        return [
            ...$staticCase,
            ...$enumCases,
        ];
    }
}
