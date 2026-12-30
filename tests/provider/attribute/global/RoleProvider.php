<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

use PHPForge\Support\EnumDataProvider;
use Stringable;
use uiawesome\html\core\attribute\values\{GlobalAttribute, Role};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\HasRoleTest} test cases.
 */
final class RoleProvider
{
    /**
     * @phpstan-return array<
     *   string,
     *   array{string|Stringable|UnitEnum|null, mixed[], string|Stringable|UnitEnum|null, string, string}
     * >
     */
    public static function values(): array
    {
        $enumCases = EnumDataProvider::attributeCases(Role::class, GlobalAttribute::ROLE);

        $stringable = new class implements Stringable {
            public function __toString(): string
            {
                return 'alert';
            }
        };

        $staticCase = [
            'null' => [
                null,
                [],
                null,
                '',
                "Should return an empty string when the attribute is set to 'null'.",
            ],
            'replace existing' => [
                'button',
                ['role' => 'alert'],
                'button',
                ' role="button"',
                "Should return new 'role' after replacing the existing 'role' attribute.",
            ],
            'string' => [
                'alert',
                [],
                'alert',
                ' role="alert"',
                'Should return the attribute value after setting it.',
            ],
            'string digital publishing role' => [
                'doc-chapter',
                [],
                'doc-chapter',
                ' role="doc-chapter"',
                'Should return the attribute value after setting it.',
            ],
            'string fallback roles' => [
                'none presentation',
                [],
                'none presentation',
                ' role="none presentation"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                $stringable,
                [],
                $stringable,
                ' role="alert"',
                'Should return the attribute value after setting it with a Stringable instance.',
            ],
            'unset with null' => [
                null,
                ['role' => 'alert'],
                null,
                '',
                "Should unset the 'role' attribute when 'null' is provided after a value.",
            ],
        ];

        return [
            ...$staticCase,
            ...$enumCases,
        ];
    }
}
