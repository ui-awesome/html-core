<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\HasMicroDataTest} test cases.
 */
final class ItemScopeProvider
{
    /**
     * @phpstan-return array<string, array{bool|null, mixed[], bool|string|null, string, string}>
     */
    public static function values(): array
    {
        return [
            'boolean false' => [
                false,
                [],
                false,
                '',
                "Should return 'false' when setting boolean 'false'.",
            ],
            'boolean true' => [
                true,
                [],
                true,
                ' itemscope',
                "Should return 'true' when setting boolean 'true'.",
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
                ['itemscope' => false],
                true,
                ' itemscope',
                "Should return 'true' after replacing the existing 'itemscope' attribute.",
            ],
            'unset with null' => [
                null,
                ['itemscope' => true],
                null,
                '',
                "Should unset the 'itemscope' attribute when 'null' is provided after a value.",
            ],
        ];
    }
}
