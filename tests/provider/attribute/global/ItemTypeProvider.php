<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

use Stringable;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\HasMicroDataTest} test cases.
 */
final class ItemTypeProvider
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
                return 'http://schema.org/Book';
            }
        };

        return [
            'null' => [
                null,
                [],
                null,
                '',
                "Should return an empty string when the attribute is set to 'null'.",
            ],
            'replace existing' => [
                'http://schema.org/Book',
                ['itemtype' => 'http://schema.org/Movie'],
                'http://schema.org/Book',
                ' itemtype="http://schema.org/Book"',
                "Should return new 'itemtype' after replacing the existing 'itemtype' attribute.",
            ],
            'string' => [
                'http://schema.org/Book',
                [],
                'http://schema.org/Book',
                ' itemtype="http://schema.org/Book"',
                'Should return the attribute value after setting it.',
            ],
            'string several types' => [
                'https://schema.org/Book https://schema.org/Product',
                [],
                'https://schema.org/Book https://schema.org/Product',
                ' itemtype="https://schema.org/Book https://schema.org/Product"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                $stringable,
                [],
                $stringable,
                ' itemtype="http://schema.org/Book"',
                'Should return the attribute value after setting it with a Stringable instance.',
            ],
            'unset with null' => [
                null,
                ['itemtype' => 'http://schema.org/Book'],
                null,
                '',
                "Should unset the 'itemtype' attribute when 'null' is provided after a value.",
            ],
        ];
    }
}
