<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

use PHPForge\Support\EnumDataProvider;
use uiawesome\html\core\attribute\values\{GlobalAttribute, InputMode};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\HasInputModeTest} test cases.
 */
final class InputModeProvider
{
    /**
     * @phpstan-return array<string, array{string|UnitEnum|null, mixed[], string|UnitEnum|null, string, string}>
     */
    public static function values(): array
    {
        $enumCases = EnumDataProvider::attributeCases(InputMode::class, GlobalAttribute::INPUTMODE);

        $staticCases = [
            'null' => [
                null,
                [],
                null,
                '',
                "Should return an empty string when the attribute is set to 'null'.",
            ],
            'replace existing' => [
                'decimal',
                ['inputmode' => 'numeric'],
                'decimal',
                ' inputmode="decimal"',
                "Should return new 'inputmode' after replacing the existing 'inputmode' attribute.",
            ],
            'string' => [
                'text',
                [],
                'text',
                ' inputmode="text"',
                'Should return the attribute value after setting it.',
            ],
            'unset with null' => [
                null,
                ['inputmode' => 'text'],
                null,
                '',
                "Should unset the 'inputmode' attribute when 'null' is provided after a value.",
            ],
        ];

        return [
            ...$enumCases,
            ...$staticCases,
        ];
    }
}
