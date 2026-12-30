<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

use PHPForge\Support\EnumDataProvider;
use uiawesome\html\core\attribute\values\{Autocorrect, GlobalAttribute};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\HasAutocorrectTest} test cases.
 */
final class AutocorrectProvider
{
    /**
     * @phpstan-return array<string, array{string|UnitEnum|null, mixed[], string|UnitEnum|null, string, string}>
     */
    public static function values(): array
    {
        $enumCases = EnumDataProvider::attributeCases(Autocorrect::class, GlobalAttribute::AUTOCORRECT);

        $staticCases = [
            'null' => [
                null,
                [],
                null,
                '',
                "Should return an empty string when the attribute is set to 'null'.",
            ],
            'replace existing' => [
                'on',
                ['autocorrect' => 'off'],
                'on',
                ' autocorrect="on"',
                "Should return new 'autocorrect' after replacing the existing 'autocorrect' attribute.",
            ],
            'string' => [
                'on',
                [],
                'on',
                ' autocorrect="on"',
                'Should return the attribute value after setting it.',
            ],
            'unset with null' => [
                null,
                ['autocorrect' => 'on'],
                null,
                '',
                "Should unset the 'autocorrect' attribute when 'null' is provided after a value.",
            ],
        ];

        return [
            ...$enumCases,
            ...$staticCases,
        ];
    }
}
