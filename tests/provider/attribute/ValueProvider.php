<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

use PHPForge\Support\Stub\{BackedString, Unit};
use Stringable;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\HasValueTest} test cases.
 */
final class ValueProvider
{
    /**
     * @phpstan-return array<
     *   string,
     *   array{
     *     bool|float|int|string|Stringable|UnitEnum|null,
     *     mixed[],
     *     bool|float|int|string|Stringable|UnitEnum|null,
     *     string,
     *     string,
     *   },
     * >
     */
    public static function values(): array
    {
        $stringable = new class implements Stringable {
            public function __toString(): string
            {
                return 'text-value';
            }
        };

        return [
            'boolean false' => [
                false,
                [],
                false,
                '',
                'Should return the attribute value after setting it.',
            ],
            'boolean true' => [
                true,
                [],
                true,
                ' value',
                'Should return the attribute value after setting it.',
            ],
            'empty string' => [
                '',
                [],
                '',
                ' value=""',
                'Should render the attribute with an empty value.',
            ],
            'enum backed string' => [
                BackedString::VALUE,
                [],
                BackedString::VALUE,
                ' value="value"',
                'Should return the attribute value after setting it.',
            ],
            'enum unit' => [
                Unit::value,
                [],
                Unit::value,
                ' value="value"',
                'Should return the attribute value after setting it.',
            ],
            'float' => [
                3.14,
                [],
                3.14,
                ' value="3.14"',
                'Should return the attribute value after setting it.',
            ],
            'integer' => [
                3,
                [],
                3,
                ' value="3"',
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
                5,
                ['value' => 2],
                5,
                ' value="5"',
                "Should return new 'value' after replacing the existing 'value' attribute.",
            ],
            'string' => [
                'text-value',
                [],
                'text-value',
                ' value="text-value"',
                'Should return the attribute value after setting it.',
            ],
            'string with spaces' => [
                'text with spaces',
                [],
                'text with spaces',
                ' value="text with spaces"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                $stringable,
                [],
                $stringable,
                ' value="text-value"',
                'Should return the attribute value after setting it with a Stringable instance.',
            ],
            'unset with null' => [
                null,
                ['value' => 10],
                null,
                '',
                "Should unset the 'value' attribute when 'null' is provided after a value.",
            ],
        ];
    }
}
