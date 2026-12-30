<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

use PHPForge\Support\Stub\{BackedString, Unit};
use Stringable;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\HasSizesTest} test cases.
 */
final class SizesProvider
{
    /**
     * @phpstan-return array<
     *   string,
     *   array{string|Stringable|UnitEnum|null, mixed[], string|Stringable|UnitEnum|null, string, string}
     * >
     */
    public static function values(): array
    {
        $stringable = new class implements Stringable {
            public function __toString(): string
            {
                return 'any';
            }
        };

        return [
            'empty string' => [
                '',
                [],
                '',
                '',
                'Should omit the attribute with an empty value.',
            ],
            'enum backed string' => [
                BackedString::VALUE,
                [],
                BackedString::VALUE,
                ' sizes="value"',
                'Should return the attribute value after setting it.',
            ],
            'enum unit' => [
                Unit::value,
                [],
                Unit::value,
                ' sizes="value"',
                'Should return the attribute value after setting it.',
            ],
            'null' => [
                null,
                [],
                null,
                '',
                "Should return an empty string when the attribute is set to 'null'.",
            ],
            'replace existing' => [
                '32x32',
                ['sizes' => '16x16'],
                '32x32',
                ' sizes="32x32"',
                "Should return new 'sizes' after replacing the existing 'sizes' attribute.",
            ],
            'string' => [
                'any',
                [],
                'any',
                ' sizes="any"',
                'Should return the attribute value after setting it.',
            ],
            'string with multiple sizes' => [
                '16x16 32x32 48x48',
                [],
                '16x16 32x32 48x48',
                ' sizes="16x16 32x32 48x48"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                $stringable,
                [],
                $stringable,
                ' sizes="any"',
                'Should return the attribute value after setting it with a Stringable instance.',
            ],
            'unset with null' => [
                null,
                ['sizes' => '16x16'],
                null,
                '',
                "Should unset the 'sizes' attribute when 'null' is provided after a value.",
            ],
        ];
    }
}
