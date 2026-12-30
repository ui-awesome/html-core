<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

use PHPForge\Support\Stub\{BackedString, Unit};
use Stringable;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\HasNonceTest} test cases.
 */
final class NonceProvider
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
                return 'nonce-value';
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
                ' nonce="value"',
                'Should return the attribute value after setting it.',
            ],
            'enum unit' => [
                Unit::value,
                [],
                Unit::value,
                ' nonce="value"',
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
                'nonce-2',
                ['nonce' => 'nonce-1'],
                'nonce-2',
                ' nonce="nonce-2"',
                "Should return new 'nonce' after replacing the existing 'nonce' attribute.",
            ],
            'string' => [
                'nonce-value',
                [],
                'nonce-value',
                ' nonce="nonce-value"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                $stringable,
                [],
                $stringable,
                ' nonce="nonce-value"',
                'Should return the attribute value after setting it with a Stringable instance.',
            ],
            'unset with null' => [
                null,
                ['nonce' => 'nonce-value'],
                null,
                '',
                "Should unset the 'nonce' attribute when 'null' is provided after a value.",
            ],
        ];
    }
}
