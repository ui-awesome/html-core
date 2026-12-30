<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

use PHPForge\Support\Stub\{BackedString, Unit};
use Stringable;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\HasSrcTest} test cases.
 */
final class SrcProvider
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
                return 'https://example.com/script.js';
            }
        };

        return [
            'enum backed string' => [
                BackedString::VALUE,
                [],
                BackedString::VALUE,
                ' src="value"',
                'Should return the attribute value after setting it.',
            ],
            'enum unit' => [
                Unit::value,
                [],
                Unit::value,
                ' src="value"',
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
                'https://example.com/new.js',
                ['src' => 'https://example.com/old.js'],
                'https://example.com/new.js',
                ' src="https://example.com/new.js"',
                "Should return new 'src' after replacing the existing 'src' attribute.",
            ],
            'string' => [
                'https://example.com/script.js',
                [],
                'https://example.com/script.js',
                ' src="https://example.com/script.js"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                $stringable,
                [],
                $stringable,
                ' src="https://example.com/script.js"',
                'Should return the attribute value after setting it with a Stringable instance.',
            ],
            'unset with null' => [
                null,
                ['src' => 'https://example.com/script.js'],
                null,
                '',
                "Should unset the 'src' attribute when 'null' is provided after a value.",
            ],
        ];
    }
}
