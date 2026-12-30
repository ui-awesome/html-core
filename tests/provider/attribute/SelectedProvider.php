<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\CanBeSelectedTest} test cases.
 */
final class SelectedProvider
{
    /**
     * @phpstan-return array<string, array{bool|null, mixed[], bool|null, string, string}>
     */
    public static function values(): array
    {
        return [
            'boolean false' => [
                false,
                [],
                false,
                '',
                'Should return the attribute value after setting it.',
            ],
            'boolean true' => [
                true,
                [],
                true,
                ' selected',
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
                true,
                ['selected' => false],
                true,
                ' selected',
                "Should return new 'selected' after replacing the existing 'selected' attribute.",
            ],
            'unset with null' => [
                null,
                ['selected' => true],
                null,
                '',
                "Should unset the 'selected' attribute when 'null' is provided after a value.",
            ],
        ];
    }
}
