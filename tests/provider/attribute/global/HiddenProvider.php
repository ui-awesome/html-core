<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

use PHPForge\Support\EnumDataProvider;
use uiawesome\html\core\attribute\values\{GlobalAttribute, Hidden};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\CanBeHiddenTest} test cases.
 */
final class HiddenProvider
{
    /**
     * @phpstan-return array<
     *   string,
     *   array{bool|string|UnitEnum|null, mixed[], bool|string|UnitEnum|null, string, string},
     * >
     */
    public static function values(): array
    {
        return [
            ...EnumDataProvider::attributeCases(Hidden::class, GlobalAttribute::HIDDEN),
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
                ' hidden',
                'Should return the attribute value after setting it.',
            ],
            'null' => [
                null,
                [],
                null,
                '',
                "Should return an empty string when the attribute is set to 'null'.",
            ],
            'replace existing false' => [
                false,
                ['hidden' => true],
                false,
                '',
                "Should return 'false' when replacing existing 'hidden' attribute with 'false'.",
            ],
            'replace existing true' => [
                true,
                ['hidden' => false],
                true,
                ' hidden',
                "Should return 'true' when replacing existing 'hidden' attribute with 'true'.",
            ],
            'string' => [
                'until-found',
                [],
                'until-found',
                ' hidden="until-found"',
                'Should return the attribute value after setting it.',
            ],
            'unset with null' => [
                null,
                ['hidden' => true],
                null,
                '',
                "Should unset the 'hidden' attribute when 'null' is provided after a value.",
            ],
        ];
    }
}
