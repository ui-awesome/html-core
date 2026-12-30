<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

use PHPForge\Support\EnumDataProvider;
use uiawesome\html\core\attribute\values\{Attribute, Target};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\HasTargetTest} test cases.
 */
final class TargetProvider
{
    /**
     * @phpstan-return array<string, array{string|UnitEnum|null, mixed[], string|UnitEnum|null, string, string}>
     */
    public static function values(): array
    {
        $enumCases = EnumDataProvider::attributeCases(Target::class, Attribute::TARGET);

        $staticCase = [
            'null' => [
                null,
                [],
                null,
                '',
                "Should return an empty string when the attribute is set to 'null'.",
            ],
            'replace existing' => [
                '_blank',
                ['target' => '_self'],
                '_blank',
                ' target="_blank"',
                "Should return new 'target' after replacing the existing 'target' attribute.",
            ],
            'string' => [
                '_self',
                [],
                '_self',
                ' target="_self"',
                'Should return the attribute value after setting it to _self.',
            ],
            'string navigable name' => [
                'popup',
                [],
                'popup',
                ' target="popup"',
                'Should return the attribute value after setting it.',
            ],
            'unset with null' => [
                null,
                ['target' => '_blank'],
                null,
                '',
                "Should unset the 'target' attribute when 'null' is provided after a value.",
            ],
        ];

        return [
            ...$staticCase,
            ...$enumCases,
        ];
    }
}
