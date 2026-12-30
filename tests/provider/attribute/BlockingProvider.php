<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

use PHPForge\Support\EnumDataProvider;
use uiawesome\html\core\attribute\values\{Blocking, ElementAttribute};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\HasBlockingTest} test cases.
 */
final class BlockingProvider
{
    /**
     * @phpstan-return array<string, array{string|UnitEnum|null, mixed[], string|UnitEnum|null, string, string}>
     */
    public static function values(): array
    {
        $enumCases = EnumDataProvider::attributeCases(Blocking::class, ElementAttribute::BLOCKING);

        $staticCase = [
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
                'render',
                ['blocking' => 'invalid'],
                'render',
                ' blocking="render"',
                "Should return new 'blocking' after replacing the existing 'blocking' attribute.",
            ],
            'string' => [
                'render',
                [],
                'render',
                ' blocking="render"',
                'Should return the attribute value after setting it.',
            ],
            'unset with null' => [
                null,
                ['blocking' => 'render'],
                null,
                '',
                "Should unset the 'blocking' attribute when 'null' is provided after a value.",
            ],
        ];

        return [
            ...$staticCase,
            ...$enumCases,
        ];
    }
}
