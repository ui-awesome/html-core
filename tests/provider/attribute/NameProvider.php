<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

use PHPForge\Support\Stub\BackedString;
use Stringable;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\HasNameTest} test cases.
 */
final class NameProvider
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
                return 'description';
            }
        };

        return [
            'enum' => [
                BackedString::VALUE,
                [],
                BackedString::VALUE,
                ' name="value"',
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
                'description',
                ['name' => 'viewport'],
                'description',
                ' name="description"',
                "Should return new 'name' after replacing the existing 'name' attribute.",
            ],
            'string' => [
                'viewport',
                [],
                'viewport',
                ' name="viewport"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                $stringable,
                [],
                $stringable,
                ' name="description"',
                'Should return the attribute value after setting it with a Stringable instance.',
            ],
            'unset with null' => [
                null,
                ['name' => 'viewport'],
                null,
                '',
                "Should unset the 'name' attribute when 'null' is provided after a value.",
            ],
        ];
    }
}
