<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\validation;

use PHPForge\Support\Stub\{BackedInteger, BackedString, Unit};
use Stringable;
use uiawesome\html\core\attribute\validation\Syntax;
use uiawesome\html\core\attribute\values\{Direction, Rel, Role, Target};
use UnitEnum;

use function array_map;
use function constant;
use function implode;
use function range;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\validation\AttributeValidatorTest} test cases.
 *
 * Provides valid and invalid values for each grammar, taken from the specifications.
 */
final class AttributeValidatorProvider
{
    private const array INVALID = [
        'ACCESS_KEYS' => ['save', 's 10', "\xFF"],
        'CONTROL_NAME' => ['', 'isindex'],
        'ID' => ['', 'main content', "a\tb", "a\nb", "a\n", "a\fb", "a\rb", ' '],
        'INTEGER' => ['', '+5', '5.5', '1e3', ' 5', "5\n", '--5', '-', 'five', '0x1A'],
        'INTEGRITY_METADATA' => ['value', 'md5-abc', 'sha256-', 'sha256-a===', 'sha256-a,sha256-b', "sha256-a\n"],
        'ITEM_PROPERTIES' => ['', 'schema.name', ':name', 'name a.b', ' '],
        'ITEM_TYPES' => ['', 'Person', '/person', 'https:', 'https://schema.org/Person Person', ' '],
        'LANGUAGE_TAG' => [
            '',
            'a-DE', // reserved singleton as primary subtag, RFC 5646 appendix A
            'ar-a-aaa-b-bbb-a-ccc', // repeated extension, RFC 5646 appendix A
            'de-1901-1996-1901',
            'de-1901-1901',
            'de-419-DE', // two regions, RFC 5646 appendix A
            'en-',
            'en--US',
            'en-a',
            'en-a-x-private',
            'en-US-',
            'en-US-UTF8.1',
            'en-x',
            'en US',
            'en_US',
            "en\n",
            'english',
            'i-unknown',
            'x',
            'x-toolongsubtag',
        ],
        'LINK_TYPES' => ['next,prev', 'next prev:', 'shortcut', 'shortcut  icon', 'icon shortcut', 'SHORTCUT'],
        'NAVIGABLE_NAME' => ['', '_new', '_', '_blank', "a\t<", "<\n", "<\r"],
        'NAVIGABLE_TARGET' => ['', '_new', '_', '_blank ', "a\t<", "<\n", "<\r"],
        'NON_BLANK' => ['', ' ', "\t\n\f\r "],
        'NON_EMPTY' => [''],
        'NUMBER' => ['', '+1', '1.', '.', '-', ' 1', '1 ', "1\n", '1e', '1e+', 'e1', '1,5', '0x1A', 'five'],
        'ROLES' => ['', ' ', 'Button', 'none widget', 'button,link', 'doc_chapter', 'doc-', 'window', 'command'],
    ];

    private const array VALID = [
        'ACCESS_KEYS' => ['', 's', 's 0', ' s ', 'ñ', '€ 0'],
        'CONTROL_NAME' => ['isindex2'],
        'ID' => ['a', '1', '#', 'user[0].name', 'año'],
        'INTEGER' => ['0', '-0', '007', '-5', '32768'],
        'INTEGRITY_METADATA' => [
            '',
            'sha256-qznLcsROx4GACP2dm0UCKCzCG+HiZ1guq6ZZDob/Tng=',
            ' SHA384-a_b-c  sha512-a==?ct=text?b ',
        ],
        'ITEM_PROPERTIES' => ['name', "name\tcolor", 'https://example.com/color name', 'urn:isbn'],
        'ITEM_TYPES' => ['https://schema.org/Person', "https://schema.org/Book\nhttps://schema.org/Product"],
        'LANGUAGE_TAG' => [
            'az-Arab-x-AZE-derbend',
            'de-CH-1901',
            'de-CH-x-phonebk',
            'de-Qaaa',
            'EN-us',
            'en-a-myext-b-another',
            'en-a-bbb-x-a-ccc',
            'en-GB-oed',
            'en-US-u-islamcal',
            'es-419',
            'eu',
            'gl-ES',
            'hy-Latn-IT-arevela',
            'i-klingon',
            'qaa-Qaaa-QM-x-southern',
            'sgn-BE-FR',
            'sl-rozaj-biske',
            'sl-rozaj-1994',
            'sr-Latn-RS',
            'und',
            'x-private',
            'zh-cmn-Hans-CN',
            'zh-Hant-TW',
            'zh-min-nan',
        ],
        'LINK_TYPES' => [
            '',
            'alternate stylesheet',
            'NEXT',
            'https://example.com/rel me',
            'shortcut icon',
            'Shortcut Icon',
            'shortcuts',
            'stylesheet/less',
        ],
        'NAVIGABLE_NAME' => ['popup', 'my window', 'a_b', 'a<b', "a\tb", '<'],
        'NAVIGABLE_TARGET' => ['popup', 'my window', '_BLANK', '_parent', '_self', '_top', 'a_b', 'a<b', "a\tb", '<'],
        'NON_BLANK' => ['0', 'photo.png', ' photo.png ', 'año'],
        'NON_EMPTY' => ['0', ' ', "\n", 'name', "\xFF"],
        'NUMBER' => ['0', '-0', '007', '10', '-10', '1.50', '.5', '-.5', '1e3', '1E+3', '2.5e-3'],
        'ROLES' => ['doc-chapter', 'graphics-document document', "none\npresentation", 'sectionheader', 'landmarks', 'table'],
        'UNIQUE_IDS' => ['', 'price', ' price tax '],
    ];

    /**
     * @phpstan-return array<
     *   string,
     *   array{bool|float|int|string|Stringable|UnitEnum|null, int, int|null},
     * >
     */
    public static function integers(): array
    {
        return [
            'enum' => [BackedInteger::VALUE, 1, null],
            'float without fraction' => [3.0, 0, null],
            'integer' => [5, 0, null],
            'integer maximum' => [1000, 1, 1000],
            'integer minimum' => [1, 1, 1000],
            'null' => [null, 1, 1000],
            'string beyond the integer type' => ['99999999999999999999', 0, null],
            'string leading zero' => ['010', 0, null],
            'string maximum' => ['1000', 1, 1000],
            'stringable' => [self::stringable('10'), 0, 10],
        ];
    }

    /**
     * @phpstan-return array<
     *   string,
     *   array{bool|float|int|string|Stringable|UnitEnum|null, int, int|null, string, string},
     * >
     */
    public static function invalidIntegers(): array
    {
        return [
            'above the maximum' => [1001, 1, 1000, '1001', '1 <= value <= 1000'],
            'below the minimum' => [0, 1, 1000, '0', '1 <= value <= 1000'],
            'below the only minimum' => [0, 1, null, '0', 'value >= 1'],
            'boolean' => [true, 0, null, 'true', 'value >= 0'],
            'empty string' => ['', 0, null, '', 'value >= 0'],
            'fraction' => [1.5, 0, null, '1.5', 'value >= 0'],
            'negative' => [-5, 0, null, '-5', 'value >= 0'],
            'negative zero' => ['-0', 0, null, '-0', 'value >= 0'],
            'percentage' => ['10%', 0, null, '10%', 'value >= 0'],
            'plus sign' => ['+5', 0, null, '+5', 'value >= 0'],
            'string beyond the integer type' => ['99999999999999999999', 1, 1000, '99999999999999999999', '1 <= value <= 1000'],
        ];
    }

    /**
     * @phpstan-return array<
     *   string,
     *   array{bool|float|int|string|Stringable|UnitEnum|null, float, bool, string, string},
     * >
     */
    public static function invalidNumbers(): array
    {
        return [
            'below the minimum' => [-0.1, 0, false, '-0.1', 'floating-point number >= 0'],
            'boolean' => [true, -INF, false, 'true', 'floating-point number'],
            'empty string' => ['', -INF, false, '', 'floating-point number'],
            'empty string with a minimum' => ['', 0, false, '', 'floating-point number >= 0'],
            'equal to the exclusive minimum' => ['0.0', 0, true, '0.0', 'floating-point number > 0'],
            'infinite' => [INF, -INF, false, 'INF', 'floating-point number'],
            'percentage' => ['50%', 0, false, '50%', 'floating-point number >= 0'],
            'trailing point' => ['1.', -INF, false, '1.', 'floating-point number'],
        ];
    }

    /**
     * @phpstan-return array<string, array{string, Syntax}>
     */
    public static function invalidValues(): array
    {
        $cases = [];

        foreach (self::INVALID as $name => $values) {
            foreach ($values as $value) {
                $cases["{$name}: {$value}"] = [$value, constant(Syntax::class . "::{$name}")];
            }
        }

        return $cases;
    }

    /**
     * @phpstan-return array<string, array{string|Stringable|UnitEnum|null}>
     */
    public static function keywordLists(): array
    {
        return [
            'empty string' => [''],
            'enum' => [Direction::RTL],
            'long list' => [" LTR\trtl\nAuto "],
            'null' => [null],
            'string' => ['ltr'],
            'stringable' => [self::stringable('ltr rtl')],
            'whitespace' => [' '],
        ];
    }

    /**
     * @phpstan-return array<string, array{string|Stringable|UnitEnum|null}>
     */
    public static function keywords(): array
    {
        return [
            'enum' => [Direction::RTL],
            'null' => [null],
            'string' => ['rtl'],
            'string uppercase' => ['RTL'],
            'stringable' => [self::stringable('Rtl')],
        ];
    }

    /**
     * @phpstan-return array<string, array{bool|float|int|string|Stringable|UnitEnum|null, float, bool}>
     */
    public static function numbers(): array
    {
        return [
            'above the exclusive minimum' => ['0.001', 0, true],
            'enum' => [BackedInteger::VALUE, 0, false],
            'equal to the minimum' => [0, 0, false],
            'float' => [0.5, 0, true],
            'float with an exponent' => [1.0E+25, -INF, false],
            'integer negative' => [-10, -INF, false],
            'null' => [null, 0, true],
            'string' => ['-.5', -INF, false],
            'stringable' => [self::stringable('6.02E-23'), 0, true],
        ];
    }

    /**
     * @phpstan-return array<string, array{string, Syntax}>
     */
    public static function repeatedTokens(): array
    {
        return [
            'access key' => ['s 0 s', Syntax::ACCESS_KEYS],
            'ID' => ["price\ttax\tprice", Syntax::UNIQUE_IDS],
            'ID after form feed' => ["price\fprice", Syntax::UNIQUE_IDS],
            'ID after line feed' => ["price\nprice", Syntax::UNIQUE_IDS],
            'ID after carriage return' => ["price\rprice", Syntax::UNIQUE_IDS],
            'item property' => ['name name', Syntax::ITEM_PROPERTIES],
            'item type' => ['https://schema.org/Book https://schema.org/Book', Syntax::ITEM_TYPES],
            'link type' => ['next prev next', Syntax::LINK_TYPES],
            'link type in another case' => ['next NEXT', Syntax::LINK_TYPES],
        ];
    }

    /**
     * @phpstan-return array<string, array{string|Stringable|UnitEnum|null, Syntax}>
     */
    public static function uniqueTokens(): array
    {
        return [
            'empty string' => ['', Syntax::LINK_TYPES],
            'enum' => [Rel::NOOPENER, Syntax::LINK_TYPES],
            'IDs in different case' => ['price Price', Syntax::UNIQUE_IDS],
            'IDs with leading and trailing whitespace' => [' price  tax ', Syntax::UNIQUE_IDS],
            'long list' => [implode(' ', array_map(static fn(int $id): string => "id-{$id}", range(1, 5000))), Syntax::UNIQUE_IDS],
            'null' => [null, Syntax::LINK_TYPES],
            'string' => ['noopener noreferrer', Syntax::LINK_TYPES],
            'stringable' => [self::stringable('noopener noreferrer'), Syntax::LINK_TYPES],
        ];
    }

    /**
     * @phpstan-return array<string, array{bool|float|int|string|Stringable|UnitEnum|null, Syntax, string}>
     */
    public static function validValues(): array
    {
        $cases = [
            'enum backed string' => [BackedString::VALUE, Syntax::ID, 'value'],
            'enum unit' => [Unit::value, Syntax::ID, 'value'],
            'null' => [null, Syntax::ID, ''],
            'float' => [1.5, Syntax::NON_BLANK, '1.5'],
            'integer' => [-5, Syntax::INTEGER, '-5'],
            'stringable' => [self::stringable('eu'), Syntax::LANGUAGE_TAG, 'eu'],
        ];

        foreach (self::VALID as $name => $values) {
            foreach ($values as $value) {
                $cases["{$name}: {$value}"] = [$value, constant(Syntax::class . "::{$name}"), $value];
            }
        }

        $enums = [
            [Rel::cases(), Syntax::LINK_TYPES],
            [Role::cases(), Syntax::ROLES],
            [Target::cases(), Syntax::NAVIGABLE_TARGET],
        ];

        foreach ($enums as [$enumCases, $syntax]) {
            foreach ($enumCases as $case) {
                $cases["enum case {$syntax->name}: {$case->value}"] = [$case, $syntax, $case->value];
            }
        }

        return $cases;
    }

    private static function stringable(string $value): Stringable
    {
        return new readonly class ($value) implements Stringable {
            public function __construct(private string $value) {}

            public function __toString(): string
            {
                return $this->value;
            }
        };
    }
}
