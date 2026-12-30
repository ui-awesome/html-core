<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

use PHPForge\Support\EnumDataProvider;
use uiawesome\html\core\attribute\values\{GlobalAttribute, Popover};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\HasPopoverTest} test cases.
 */
final class PopoverProvider
{
    /**
     * @phpstan-return array<string, array{string|UnitEnum|null, mixed[], string|UnitEnum|null, string, string}>
     */
    public static function values(): array
    {
        $enumCases = EnumDataProvider::attributeCases(Popover::class, GlobalAttribute::POPOVER);

        $staticCases = [
            'null' => [
                null,
                [],
                null,
                '',
                "Should return an empty string when the attribute is set to 'null'.",
            ],
            'replace existing' => [
                'manual',
                ['popover' => 'auto'],
                'manual',
                ' popover="manual"',
                "Should return new 'popover' after replacing the existing 'popover' attribute.",
            ],
            'string' => [
                'auto',
                [],
                'auto',
                ' popover="auto"',
                'Should return the attribute value after setting it.',
            ],
            'unset with null' => [
                null,
                ['popover' => 'auto'],
                null,
                '',
                "Should unset the 'popover' attribute when 'null' is provided after a value.",
            ],
        ];

        return [
            ...$enumCases,
            ...$staticCases,
        ];
    }
}
