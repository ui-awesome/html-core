<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

use PHPForge\Support\Stub\{BackedString, Unit};
use Stringable;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\HasMicroDataTest} test cases.
 */
final class ItemIdProvider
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
                return 'id-one';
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
                ' itemid="value"',
                'Should return the attribute value after setting it.',
            ],
            'enum unit' => [
                Unit::value,
                [],
                Unit::value,
                ' itemid="value"',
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
                'new-id',
                ['itemid' => 'old-id'],
                'new-id',
                ' itemid="new-id"',
                "Should return new 'itemid' after replacing the existing 'itemid' attribute.",
            ],
            'string' => [
                'id-one',
                [],
                'id-one',
                ' itemid="id-one"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                $stringable,
                [],
                $stringable,
                ' itemid="id-one"',
                'Should return the attribute value after setting it with a Stringable instance.',
            ],
            'unset with null' => [
                null,
                ['itemid' => 'id-two'],
                null,
                '',
                "Should unset the 'itemid' attribute when 'null' is provided after a value.",
            ],
        ];
    }
}
