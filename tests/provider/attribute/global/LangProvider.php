<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

use PHPForge\Support\EnumDataProvider;
use Stringable;
use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\core\tests\support\stub\Locale;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\HasLangTest} test cases.
 */
final class LangProvider
{
    /**
     * @phpstan-return array<
     *   string,
     *   array{string|Stringable|UnitEnum|null, mixed[], string|Stringable|UnitEnum|null, string, string},
     * >
     */
    public static function values(): array
    {
        $enumCases = EnumDataProvider::attributeCases(Locale::class, GlobalAttribute::LANG);

        $stringable = new class implements Stringable {
            public function __toString(): string
            {
                return 'en';
            }
        };

        $staticCase = [
            'empty string' => [
                '',
                [],
                '',
                ' lang=""',
                'Should render the attribute with an empty value.',
            ],
            'null' => [
                null,
                [],
                null,
                '',
                "Should return an empty string when the attribute is set to 'null'.",
            ],
            'replace existing' => [
                'de',
                ['lang' => 'it'],
                'de',
                ' lang="de"',
                "Should return new 'lang' after replacing the existing 'lang' attribute.",
            ],
            'string' => [
                'en',
                [],
                'en',
                ' lang="en"',
                'Should return the attribute value after setting it.',
            ],
            'string region' => [
                'gl-ES',
                [],
                'gl-ES',
                ' lang="gl-ES"',
                'Should return the attribute value after setting it.',
            ],
            'string script and region' => [
                'zh-Hant-TW',
                [],
                'zh-Hant-TW',
                ' lang="zh-Hant-TW"',
                'Should return the attribute value after setting it.',
            ],
            'string without enum case' => [
                'eu',
                [],
                'eu',
                ' lang="eu"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                $stringable,
                [],
                $stringable,
                ' lang="en"',
                'Should return the attribute value after setting it with a Stringable instance.',
            ],
            'unset with null' => [
                null,
                ['lang' => 'fr'],
                null,
                '',
                "Should unset the 'lang' attribute when 'null' is provided after a value.",
            ],
        ];

        return [
            ...$staticCase,
            ...$enumCases,
        ];
    }
}
