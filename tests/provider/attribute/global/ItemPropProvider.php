<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

use PHPForge\Support\Stub\{BackedString, Unit};
use Stringable;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\HasMicroDataTest} test cases.
 */
final class ItemPropProvider
{
    /**
     * @phpstan-return array<
     *   string,
     *   array{string|Stringable|UnitEnum|null, mixed[], string|Stringable|UnitEnum|null, string, string},
     * >
     */
    public static function values(): array
    {
        $stringable = new class implements Stringable {
            public function __toString(): string
            {
                return 'name';
            }
        };

        return [
            'enum backed string' => [
                BackedString::VALUE,
                [],
                BackedString::VALUE,
                ' itemprop="value"',
                'Should return the attribute value after setting it.',
            ],
            'enum unit' => [
                Unit::value,
                [],
                Unit::value,
                ' itemprop="value"',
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
                'name',
                ['itemprop' => 'director'],
                'name',
                ' itemprop="name"',
                "Should return new 'itemprop' after replacing the existing 'itemprop' attribute.",
            ],
            'string' => [
                'name',
                [],
                'name',
                ' itemprop="name"',
                'Should return the attribute value after setting it.',
            ],
            'string several properties' => [
                'name https://example.com/color',
                [],
                'name https://example.com/color',
                ' itemprop="name https://example.com/color"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                $stringable,
                [],
                $stringable,
                ' itemprop="name"',
                'Should return the attribute value after setting it with a Stringable instance.',
            ],
            'unset with null' => [
                null,
                ['itemprop' => 'name'],
                null,
                '',
                "Should unset the 'itemprop' attribute when 'null' is provided after a value.",
            ],
        ];
    }
}
