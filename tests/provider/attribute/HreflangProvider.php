<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

use Stringable;
use uiawesome\html\core\tests\support\stub\Locale;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\HasHreflangTest} test cases.
 */
final class HreflangProvider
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
                return 'es';
            }
        };

        return [
            'enum' => [
                Locale::SPANISH,
                [],
                Locale::SPANISH,
                ' hreflang="es"',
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
                'es',
                ['hreflang' => 'en'],
                'es',
                ' hreflang="es"',
                "Should return new 'hreflang' after replacing the existing 'hreflang' attribute.",
            ],
            'string' => [
                'en',
                [],
                'en',
                ' hreflang="en"',
                'Should return the attribute value after setting it.',
            ],
            'string private use' => [
                'x-default',
                [],
                'x-default',
                ' hreflang="x-default"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                $stringable,
                [],
                $stringable,
                ' hreflang="es"',
                'Should return the attribute value after setting it with a Stringable instance.',
            ],
            'unset with null' => [
                null,
                ['hreflang' => 'en'],
                null,
                '',
                "Should unset the 'hreflang' attribute when 'null' is provided after a value.",
            ],
        ];
    }
}
