<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute\validation;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group, TestWith};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\{Direction, GlobalAttribute};
use uiawesome\html\core\tests\provider\attribute\validation\AttributeValidatorProvider;
use uiawesome\html\helper\exception\Message as HelperMessage;
use UnitEnum;

/**
 * Unit tests for the {@see AttributeValidator} class and the {@see Syntax} grammars.
 *
 * {@see AttributeValidatorProvider} for test case data providers.
 */
#[Group('validation')]
final class AttributeValidatorTest extends TestCase
{
    #[DataProviderExternal(AttributeValidatorProvider::class, 'integers')]
    public function testIntegerAcceptsValue(
        bool|float|int|string|Stringable|UnitEnum|null $value,
        int $min,
        int|null $max,
    ): void {
        $this->expectNotToPerformAssertions();

        AttributeValidator::integer($value, 'attribute', $min, $max);
    }

    public function testIntegerAndNumberAcceptZeroByDefault(): void
    {
        $this->expectNotToPerformAssertions();

        AttributeValidator::integer(0, 'attribute');
        AttributeValidator::number(0, 'attribute', 0);
    }

    #[DataProviderExternal(AttributeValidatorProvider::class, 'keywords')]
    public function testKeywordAcceptsValue(string|Stringable|UnitEnum|null $value): void
    {
        $this->expectNotToPerformAssertions();

        AttributeValidator::keyword($value, Direction::class, GlobalAttribute::DIR);
    }

    #[DataProviderExternal(AttributeValidatorProvider::class, 'keywordLists')]
    public function testKeywordsAcceptsValue(string|Stringable|UnitEnum|null $value): void
    {
        $this->expectNotToPerformAssertions();

        AttributeValidator::keywords($value, Direction::class, GlobalAttribute::DIR);
    }

    #[DataProviderExternal(AttributeValidatorProvider::class, 'numbers')]
    public function testNumberAcceptsValue(
        bool|float|int|string|Stringable|UnitEnum|null $value,
        float $min,
        bool $exclusive,
    ): void {
        $this->expectNotToPerformAssertions();

        AttributeValidator::number($value, 'attribute', $min, $exclusive);
    }

    public function testSyntaxAcceptsEmptyStringOnRequest(): void
    {
        self::assertSame(
            '',
            AttributeValidator::syntax('', Syntax::LANGUAGE_TAG, 'attribute', allowEmpty: true),
            'Text must match the value.',
        );
    }

    #[DataProviderExternal(AttributeValidatorProvider::class, 'validValues')]
    public function testSyntaxReturnsTextOfValue(
        bool|float|int|string|Stringable|UnitEnum|null $value,
        Syntax $syntax,
        string $expected,
    ): void {
        self::assertSame(
            $expected,
            AttributeValidator::syntax($value, $syntax, 'attribute'),
            'Text must match the value.',
        );
    }

    public function testThrowInvalidArgumentExceptionForNegativeIntegerByDefault(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(Message::ATTRIBUTE_INVALID_VALUE->getMessage('-1', 'attribute', 'value >= 0'));

        AttributeValidator::integer(-1, 'attribute');
    }

    public function testThrowInvalidArgumentExceptionForRepeatedKeyword(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage('rtl RTL', 'dir', 'unique keywords separated by spaces'),
        );

        AttributeValidator::keywords('rtl RTL', Direction::class, GlobalAttribute::DIR);
    }

    #[DataProviderExternal(AttributeValidatorProvider::class, 'repeatedTokens')]
    public function testThrowInvalidArgumentExceptionForRepeatedToken(string $value, Syntax $syntax): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage($value, 'attribute', $syntax->expected()),
        );

        AttributeValidator::uniqueTokens($value, $syntax, 'attribute');
    }

    public function testThrowInvalidArgumentExceptionForSyntaxWhenOnlyEmptyStringIsAllowed(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage('en_US', 'attribute', 'BCP 47 language tag'),
        );

        AttributeValidator::syntax('en_US', Syntax::LANGUAGE_TAG, 'attribute', allowEmpty: true);
    }

    #[TestWith([''])]
    #[TestWith(['LTRB'])]
    public function testThrowInvalidArgumentExceptionForUnknownKeyword(string $value): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            HelperMessage::VALUE_NOT_IN_LIST->getMessage($value, 'dir', "auto', 'ltr', 'rtl"),
        );

        AttributeValidator::keyword($value, Direction::class, GlobalAttribute::DIR);
    }

    public function testThrowInvalidArgumentExceptionForUnknownKeywordInList(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            HelperMessage::VALUE_NOT_IN_LIST->getMessage('ltrb', 'dir', "auto', 'ltr', 'rtl"),
        );

        AttributeValidator::keywords('ltr LTRB', Direction::class, GlobalAttribute::DIR);
    }

    #[DataProviderExternal(AttributeValidatorProvider::class, 'invalidValues')]
    public function testThrowInvalidArgumentExceptionForValueOutsideGrammar(string $value, Syntax $syntax): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage($value, 'attribute', $syntax->expected()),
        );

        AttributeValidator::syntax($value, $syntax, 'attribute');
    }

    #[DataProviderExternal(AttributeValidatorProvider::class, 'invalidIntegers')]
    public function testThrowInvalidArgumentExceptionForValueOutsideIntegerRange(
        bool|float|int|string|Stringable|UnitEnum|null $value,
        int $min,
        int|null $max,
        string $text,
        string $expected,
    ): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage($text, 'attribute', $expected),
        );

        AttributeValidator::integer($value, 'attribute', $min, $max);
    }

    #[DataProviderExternal(AttributeValidatorProvider::class, 'invalidNumbers')]
    public function testThrowInvalidArgumentExceptionForValueOutsideNumberRange(
        bool|float|int|string|Stringable|UnitEnum|null $value,
        float $min,
        bool $exclusive,
        string $text,
        string $expected,
    ): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage($text, 'attribute', $expected),
        );

        AttributeValidator::number($value, 'attribute', $min, $exclusive);
    }

    #[DataProviderExternal(AttributeValidatorProvider::class, 'uniqueTokens')]
    public function testUniqueTokensAcceptsValue(string|Stringable|UnitEnum|null $value, Syntax $syntax): void
    {
        $this->expectNotToPerformAssertions();

        AttributeValidator::uniqueTokens($value, $syntax, 'attribute');
    }
}
