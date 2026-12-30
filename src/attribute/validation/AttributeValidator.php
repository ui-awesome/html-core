<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\validation;

use BackedEnum;
use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\helper\{Enum, Validator};
use uiawesome\html\helper\exception\Message as HelperMessage;
use UnitEnum;

use function array_column;
use function array_unique;
use function implode;
use function is_string;
use function preg_match;
use function preg_match_all;
use function strpbrk;
use function strtolower;

/**
 * Validates attribute values against the keywords, the numbers or the grammar that their specification defines.
 *
 * `null` always passes, because it removes the attribute. An empty string is not a keyword or a number, and passes only
 * a grammar that accepts a value without characters, such as a list without tokens.
 */
final class AttributeValidator
{
    /**
     * Validates that a value is a valid non-negative integer within a range.
     *
     * Use {@see Syntax::INTEGER} with {@see AttributeValidator::syntax()} for an integer that can be negative.
     *
     * @param bool|float|int|string|Stringable|UnitEnum|null $value Value to validate.
     * @param string|UnitEnum $attribute Attribute name for error reporting.
     * @param int $min Minimum value (inclusive).
     * @param int|null $max Maximum value (inclusive), or `null` for no upper bound.
     *
     * @throws InvalidArgumentException If the value has anything but ASCII digits or is out of the range.
     *
     * @see https://html.spec.whatwg.org/multipage/common-microsyntaxes.html#non-negative-integers
     */
    public static function integer(
        bool|float|int|string|Stringable|UnitEnum|null $value,
        string|UnitEnum $attribute,
        int $min = 0,
        int|null $max = null,
    ): void {
        if ($value === null) {
            return;
        }

        $text = self::text($value);

        // `intLike()` checks the range, but it also accepts a leading plus sign
        if (preg_match(Syntax::INTEGER->value, $text) !== 1 || Validator::intLike($text, $min, $max) === false) {
            throw self::invalidValue(
                $text,
                $attribute,
                $max === null ? "value >= {$min}" : "{$min} <= value <= {$max}",
            );
        }
    }

    /**
     * Validates that a value is one of the keywords of an enumerated attribute.
     *
     * Compares ASCII case-insensitively, as the HTML standard does for enumerated attributes. An empty string throws,
     * also where the standard maps it to a state: use the keyword of that state, such as `anonymous` in `crossorigin`.
     *
     * @param string|Stringable|UnitEnum|null $value Value to validate.
     * @param string $keywords Backed enum class whose backing values are the keywords, in lowercase.
     * @param string|UnitEnum $attribute Attribute name for error reporting.
     *
     * @phpstan-param class-string<BackedEnum> $keywords
     *
     * @throws InvalidArgumentException If the value is not one of the keywords.
     *
     * @see https://html.spec.whatwg.org/multipage/common-microsyntaxes.html#keywords-and-enumerated-attributes
     */
    public static function keyword(
        string|Stringable|UnitEnum|null $value,
        string $keywords,
        string|UnitEnum $attribute,
    ): void {
        $keyword = $value === null || is_string($value) ? $value : Enum::normalizeStringValue($value);

        if ($keyword === '') {
            throw new InvalidArgumentException(
                HelperMessage::VALUE_NOT_IN_LIST->getMessage(
                    '',
                    Enum::normalizeStringValue($attribute),
                    implode("', '", array_column($keywords::cases(), 'value')),
                ),
            );
        }

        Validator::oneOfEnum($keyword, $keywords, $attribute);
    }

    /**
     * Validates that a value is a list of unique keywords separated by ASCII whitespace.
     *
     * Compares ASCII case-insensitively. A list without keywords is valid.
     *
     * @param string|Stringable|UnitEnum|null $value Value to validate.
     * @param string $keywords Backed enum class whose backing values are the keywords, in lowercase.
     * @param string|UnitEnum $attribute Attribute name for error reporting.
     *
     * @phpstan-param class-string<BackedEnum> $keywords
     *
     * @throws InvalidArgumentException If a token is not one of the keywords or appears more than once.
     *
     * @see https://html.spec.whatwg.org/multipage/common-microsyntaxes.html#space-separated-tokens
     */
    public static function keywords(
        string|Stringable|UnitEnum|null $value,
        string $keywords,
        string|UnitEnum $attribute,
    ): void {
        if ($value === null) {
            return;
        }

        $text = self::text($value);
        $tokens = self::tokens(strtolower($text));

        foreach ($tokens as $token) {
            self::keyword($token, $keywords, $attribute);
        }

        if ($tokens !== array_unique($tokens)) {
            throw self::invalidValue(
                $text,
                $attribute,
                'unique keywords separated by spaces',
            );
        }
    }

    /**
     * Validates that a value is a valid floating-point number, which can have a fraction and an exponent.
     *
     * @param bool|float|int|string|Stringable|UnitEnum|null $value Value to validate.
     * @param string|UnitEnum $attribute Attribute name for error reporting.
     * @param float $min Minimum value.
     * @param bool $exclusive Whether the value must be greater than the minimum.
     *
     * @throws InvalidArgumentException If the value is not a number or is out of the range.
     *
     * @see https://html.spec.whatwg.org/multipage/common-microsyntaxes.html#floating-point-numbers
     */
    public static function number(
        bool|float|int|string|Stringable|UnitEnum|null $value,
        string|UnitEnum $attribute,
        float $min = -INF,
        bool $exclusive = false,
    ): void {
        if ($value === null) {
            return;
        }

        $text = self::text($value);

        $number = preg_match(Syntax::NUMBER->value, $text) === 1 ? (float) $text : NAN;

        if ($number > $min || ($exclusive === false && $number === $min)) {
            return;
        }

        $range = $min === -INF ? '' : ($exclusive ? ' > ' : ' >= ') . $min;

        throw self::invalidValue(
            $text,
            $attribute,
            Syntax::NUMBER->expected() . $range,
        );
    }

    /**
     * Validates that a value matches a grammar.
     *
     * @param bool|float|int|string|Stringable|UnitEnum|null $value Value to validate.
     * @param Syntax $syntax Grammar that the value must match.
     * @param string|UnitEnum $attribute Attribute name for error reporting.
     * @param bool $allowEmpty Whether the attribute also accepts an empty string, which the grammar does not match.
     *
     * @throws InvalidArgumentException If the value does not match the grammar.
     *
     * @return string Text of the value, or an empty string for `null`.
     */
    public static function syntax(
        bool|float|int|string|Stringable|UnitEnum|null $value,
        Syntax $syntax,
        string|UnitEnum $attribute,
        bool $allowEmpty = false,
    ): string {
        if ($value === null) {
            return '';
        }

        $text = self::text($value);

        if (preg_match($syntax->value, $text) !== 1 && ($allowEmpty === false || $text !== '')) {
            throw self::invalidValue($text, $attribute, $syntax->expected());
        }

        return $text;
    }

    /**
     * Validates that a space-separated list matches a grammar and repeats no token.
     *
     * Compares tokens case-sensitively, except for {@see Syntax::LINK_TYPES}.
     *
     * @param string|Stringable|UnitEnum|null $value Value to validate.
     * @param Syntax $syntax Grammar that the list must match.
     * @param string|UnitEnum $attribute Attribute name for error reporting.
     *
     * @throws InvalidArgumentException If the list does not match the grammar or repeats a token.
     */
    public static function uniqueTokens(
        string|Stringable|UnitEnum|null $value,
        Syntax $syntax,
        string|UnitEnum $attribute,
    ): void {
        $text = self::syntax($value, $syntax, $attribute);
        $list = $syntax === Syntax::LINK_TYPES ? strtolower($text) : $text;

        // a value without a separator has one token, so only a list pays for the comparison
        if (strpbrk($list, "\t\n\f\r ") !== false) {
            $tokens = self::tokens($list);

            if ($tokens !== array_unique($tokens)) {
                throw self::invalidValue($text, $attribute, $syntax->expected());
            }
        }
    }

    /**
     * Returns the exception for a value that an attribute does not accept.
     */
    private static function invalidValue(
        string $value,
        string|UnitEnum $attribute,
        string $expected,
    ): InvalidArgumentException {
        return new InvalidArgumentException(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                $value,
                Enum::normalizeStringValue($attribute),
                $expected,
            ),
        );
    }

    /**
     * Returns the text that a value renders.
     */
    private static function text(bool|float|int|string|Stringable|UnitEnum $value): string
    {
        return is_string($value)
            ? $value
            : Enum::normalizeStringValue($value);
    }

    /**
     * Returns the tokens of a list separated by ASCII whitespace.
     *
     * @return string[] Tokens in order, repeated ones included.
     *
     * @phpstan-return list<string>
     */
    private static function tokens(string $list): array
    {
        preg_match_all('/[^\t\n\f\r ]+/', $list, $matches);

        return $matches[0];
    }
}
