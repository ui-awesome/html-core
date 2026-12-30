<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

use PHPForge\Support\EnumDataProvider;
use uiawesome\html\core\attribute\values\{Draggable, GlobalAttribute};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\HasDraggableTest} test cases.
 */
final class DraggableProvider
{
    /**
     * @phpstan-return array<string, array{bool|string|UnitEnum|null, mixed[], string|UnitEnum|null, string, string}>
     */
    public static function values(): array
    {
        $enumCases = EnumDataProvider::attributeCases(Draggable::class, GlobalAttribute::DRAGGABLE);

        $staticCase = [
            'boolean false' => [
                false,
                [],
                'false',
                ' draggable="false"',
                'Should return the attribute value after setting it.',
            ],
            'boolean true' => [
                true,
                [],
                'true',
                ' draggable="true"',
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
                ['draggable' => 'false'],
                'true',
                ' draggable="true"',
                "Should return new 'draggable' after replacing the existing 'draggable' attribute.",
            ],
            'string boolean false' => [
                'false',
                [],
                'false',
                ' draggable="false"',
                'Should return the attribute value after setting it.',
            ],
            'string boolean true' => [
                'true',
                [],
                'true',
                ' draggable="true"',
                'Should return the attribute value after setting it.',
            ],
            'unset with null' => [
                null,
                ['draggable' => 'true'],
                null,
                '',
                "Should unset the 'draggable' attribute when 'null' is provided after a value.",
            ],
        ];

        return [
            ...$staticCase,
            ...$enumCases,
        ];
    }
}
