<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

use PHPForge\Support\EnumDataProvider;
use uiawesome\html\core\attribute\values\{Direction, GlobalAttribute};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\HasDirTest} test cases.
 */
final class DirProvider
{
    /**
     * @phpstan-return array<string, array{string|UnitEnum|null, mixed[], string|UnitEnum|null, string, string}>
     */
    public static function values(): array
    {
        $enumCases = EnumDataProvider::attributeCases(Direction::class, GlobalAttribute::DIR);

        $staticCase = [
            'null' => [
                null,
                [],
                null,
                '',
                "Should return an empty string when the attribute is set to 'null'.",
            ],
            'replace existing' => [
                'auto',
                ['dir' => 'ltr'],
                'auto',
                ' dir="auto"',
                "Should return new 'dir' after replacing the existing 'dir' attribute.",
            ],
            'string' => [
                'ltr',
                [],
                'ltr',
                ' dir="ltr"',
                'Should return the attribute value after setting it.',
            ],
            'unset with null' => [
                null,
                ['dir' => 'ltr'],
                null,
                '',
                "Should unset the 'dir' attribute when 'null' is provided after a value.",
            ],
        ];

        return [
            ...$staticCase,
            ...$enumCases,
        ];
    }
}
