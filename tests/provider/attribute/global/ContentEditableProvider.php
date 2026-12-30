<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

use PHPForge\Support\EnumDataProvider;
use uiawesome\html\core\attribute\values\{ContentEditable, GlobalAttribute};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\HasContentEditableTest} test cases.
 */
final class ContentEditableProvider
{
    /**
     * @phpstan-return array<string, array{bool|string|UnitEnum|null, mixed[], string|UnitEnum|null, string, string}>
     */
    public static function values(): array
    {
        $enumCases = EnumDataProvider::attributeCases(ContentEditable::class, GlobalAttribute::CONTENTEDITABLE);

        $staticCase = [
            'boolean false' => [
                false,
                [],
                'false',
                ' contenteditable="false"',
                'Should return the attribute value after setting it.',
            ],
            'boolean true' => [
                true,
                [],
                'true',
                ' contenteditable="true"',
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
                'plaintext-only',
                ['contenteditable' => 'false'],
                'plaintext-only',
                ' contenteditable="plaintext-only"',
                "Should return new 'contenteditable' after replacing the existing 'contenteditable' attribute.",
            ],
            'string with boolean false' => [
                'false',
                [],
                'false',
                ' contenteditable="false"',
                'Should return the attribute value after setting it.',
            ],
            'string with boolean true' => [
                'true',
                [],
                'true',
                ' contenteditable="true"',
                'Should return the attribute value after setting it.',
            ],
            'unset with null' => [
                null,
                ['contenteditable' => 'true'],
                null,
                '',
                "Should unset the 'contenteditable' attribute when 'null' is provided after a value.",
            ],
        ];

        return [
            ...$staticCase,
            ...$enumCases,
        ];
    }
}
