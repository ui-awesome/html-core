<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

use Stringable;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\HasAccesskeyTest} test cases.
 */
final class AccesskeyProvider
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
                return 'k';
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
            'null' => [
                null,
                [],
                null,
                '',
                "Should return an empty string when the attribute is set to 'null'.",
            ],
            'replace existing' => [
                'k',
                ['accesskey' => 'o'],
                'k',
                ' accesskey="k"',
                "Should return new 'accesskey' after replacing the existing 'accesskey' attribute.",
            ],
            'string' => [
                'k',
                [],
                'k',
                ' accesskey="k"',
                'Should return the attribute value after setting it.',
            ],
            'string several keys' => [
                's 0',
                [],
                's 0',
                ' accesskey="s 0"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                $stringable,
                [],
                $stringable,
                ' accesskey="k"',
                'Should return the attribute value after setting it with a Stringable instance.',
            ],
            'unset with null' => [
                null,
                ['accesskey' => 'o'],
                null,
                '',
                "Should unset the 'accesskey' attribute when 'null' is provided after a value.",
            ],
        ];
    }
}
