<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\HasSpellcheckTest} test cases.
 */
final class SpellcheckProvider
{
    /**
     * @phpstan-return array<string, array{bool|string|null, mixed[], string|null, string, string}>
     */
    public static function values(): array
    {
        return [
            'boolean false' => [
                false,
                [],
                'false',
                ' spellcheck="false"',
                'Should return the attribute value after setting it.',
            ],
            'boolean true' => [
                true,
                [],
                'true',
                ' spellcheck="true"',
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
                ['spellcheck' => 'false'],
                'true',
                ' spellcheck="true"',
                "Should return new 'spellcheck' after replacing the existing 'spellcheck' attribute.",
            ],
            'string boolean false' => [
                'false',
                [],
                'false',
                ' spellcheck="false"',
                'Should return the attribute value after setting it.',
            ],
            'string boolean true' => [
                'true',
                [],
                'true',
                ' spellcheck="true"',
                'Should return the attribute value after setting it.',
            ],
            'unset with null' => [
                null,
                ['spellcheck' => 'true'],
                null,
                '',
                "Should unset the 'spellcheck' attribute when 'null' is provided after a value.",
            ],
        ];
    }
}
