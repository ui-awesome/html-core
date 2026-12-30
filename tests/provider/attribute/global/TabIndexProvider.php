<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\HasTabIndexTest} test cases.
 */
final class TabIndexProvider
{
    /**
     * @phpstan-return array<string, array{int|string}>
     */
    public static function invalidValues(): array
    {
        return [
            'empty string' => [
                '',
            ],
            'string float' => [
                '5.5',
            ],
            'string non-numeric' => [
                'invalid',
            ],
            'string plus sign' => [
                '+5',
            ],
        ];
    }

    /**
     * @phpstan-return array<string, array{int|string|null, mixed[], int|string|null, string, string}>
     */
    public static function values(): array
    {
        return [
            'integer' => [
                1,
                [],
                1,
                ' tabindex="1"',
                'Should return the attribute value after setting it.',
            ],
            'integer negative' => [
                -1,
                [],
                -1,
                ' tabindex="-1"',
                'Should return the attribute value after setting it.',
            ],
            'integer negative less than -1' => [
                -5,
                [],
                -5,
                ' tabindex="-5"',
                'Should return the attribute value after setting it.',
            ],
            'integer zero' => [
                0,
                [],
                0,
                ' tabindex="0"',
                'Should return the attribute value after setting it.',
            ],
            'null' => [
                null,
                [],
                null,
                '',
                "Should return an empty 'array' when the attribute is set to 'null'.",
            ],
            'replace existing' => [
                2,
                ['tabindex' => 1],
                2,
                ' tabindex="2"',
                "Should return new 'tabindex' after replacing the existing 'tabindex' attribute.",
            ],
            'string negative' => [
                '-1',
                [],
                '-1',
                ' tabindex="-1"',
                'Should return the attribute value after setting it.',
            ],
            'string negative less than -1' => [
                '-5',
                [],
                '-5',
                ' tabindex="-5"',
                'Should return the attribute value after setting it.',
            ],
            'string numeric' => [
                '3',
                [],
                '3',
                ' tabindex="3"',
                'Should return the attribute value after setting it.',
            ],
            'string zero' => [
                '0',
                [],
                '0',
                ' tabindex="0"',
                'Should return the attribute value after setting it.',
            ],
            'unset with null' => [
                null,
                ['tabindex' => 1],
                null,
                '',
                "Should unset the 'tabindex' attribute when 'null' is provided after a value.",
            ],
        ];
    }
}
