<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\CanBeDisabledTest} test cases.
 */
final class DisabledProvider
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
                ' disabled',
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
                ['disabled' => false],
                true,
                ' disabled',
                "Should return new 'disabled' after replacing the existing 'disabled' attribute.",
            ],
            'unset with null' => [
                null,
                ['disabled' => true],
                null,
                '',
                "Should unset the 'disabled' attribute when 'null' is provided after a value.",
            ],
        ];
    }
}
