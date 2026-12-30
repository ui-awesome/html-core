<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

use PHPForge\Support\EnumDataProvider;
use uiawesome\html\core\attribute\values\{GlobalAttribute, Translate};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\HasTranslateTest} test cases.
 */
final class TranslateProvider
{
    /**
     * @phpstan-return array<string, array{bool|string|UnitEnum|null, mixed[], string|UnitEnum|null, string, string}>
     */
    public static function values(): array
    {
        $enumCases = EnumDataProvider::attributeCases(Translate::class, GlobalAttribute::TRANSLATE);

        $staticCase = [
            'boolean false' => [
                false,
                [],
                'no',
                ' translate="no"',
                'Should return the attribute value after setting it.',
            ],
            'boolean true' => [
                true,
                [],
                'yes',
                ' translate="yes"',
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
                'true',
                ['translate' => 'no'],
                'yes',
                ' translate="yes"',
                "Should return new 'translate' after replacing the existing 'translate' attribute.",
            ],
            'string boolean false' => [
                'false',
                [],
                'no',
                ' translate="no"',
                'Should return the attribute value after setting it.',
            ],
            'string boolean true' => [
                'true',
                [],
                'yes',
                ' translate="yes"',
                'Should return the attribute value after setting it.',
            ],
            'unset with null' => [
                null,
                ['translate' => 'yes'],
                null,
                '',
                "Should unset the 'translate' attribute when 'null' is provided after a value.",
            ],
        ];

        return [
            ...$staticCase,
            ...$enumCases,
        ];
    }
}
