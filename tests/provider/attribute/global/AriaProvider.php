<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute\global;

use Closure;
use PHPForge\Support\Stub\{BackedInteger, BackedString};
use Stringable;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\global\HasAriaTest} test cases.
 */
final class AriaProvider
{
    /**
     * @phpstan-return array<string, array{mixed[]}>
     */
    public static function invalidKey(): array
    {
        return [
            'empty string' => [
                ['' => 'value'],
            ],
            'integer' => [
                [1 => 'value'],
            ],
        ];
    }

    /**
     * @phpstan-return array<string, array{scalar|UnitEnum|null, string}>
     */
    public static function invalidSingleKey(): array
    {
        return [
            'empty string' => [
                '',
                'value',
            ],
            'enum key' => [
                BackedInteger::VALUE,
                'value',
            ],
        ];
    }

    /**
     * @phpstan-return array<string, array{mixed[], mixed[], string, string}>
     */
    public static function renderAttribute(): array
    {
        return [
            'boolean false' => [
                ['aria-pressed' => false],
                [],
                ' aria-pressed="false"',
                'Should return the attribute value after setting it.',
            ],
            'boolean true' => [
                ['aria-pressed' => true],
                [],
                ' aria-pressed="true"',
                'Should return the attribute value after setting it.',
            ],
            'closure with array' => [
                ['aria-controls' => static fn(): array => ['key' => 'value']],
                [],
                " aria-controls='{\"key\":\"value\"}'",
                'Should return the attribute value after setting it.',
            ],
            'closure with boolean false' => [
                ['aria-pressed' => static fn(): bool => false],
                [],
                ' aria-pressed="false"',
                'Should return the attribute value after setting it.',
            ],
            'closure with boolean true' => [
                ['aria-pressed' => static fn(): bool => true],
                [],
                ' aria-pressed="true"',
                'Should return the attribute value after setting it.',
            ],
            'closure with empty string' => [
                ['aria-label' => static fn(): string => ''],
                [],
                '',
                'Should omit the attribute with an empty value.',
            ],
            'closure with enum' => [
                ['aria-size' => static fn(): BackedInteger => BackedInteger::VALUE],
                [],
                ' aria-size="1"',
                'Should return the attribute value after setting it.',
            ],
            'closure with float' => [
                ['aria-value' => static fn(): float => 0.42],
                [],
                ' aria-value="0.42"',
                'Should return the attribute value after setting it.',
            ],
            'closure with integer' => [
                ['aria-value' => static fn(): int => 42],
                [],
                ' aria-value="42"',
                'Should return the attribute value after setting it.',
            ],
            'closure with null' => [
                ['aria-label' => static fn(): string|null => null],
                [],
                '',
                'Should return the attribute value after setting it.',
            ],
            'closure with string' => [
                ['aria-label' => static fn(): string => 'Close'],
                [],
                ' aria-label="Close"',
                'Should return the attribute value after setting it.',
            ],
            'empty string' => [
                ['aria-label' => ''],
                [],
                '',
                'Should omit the attribute with an empty value.',
            ],
            'enum value' => [
                ['aria-size' => BackedInteger::VALUE],
                [],
                ' aria-size="1"',
                'Should return the attribute value after setting it.',
            ],
            'float' => [
                ['aria-value' => 0.42],
                [],
                ' aria-value="0.42"',
                'Should return the attribute value after setting it.',
            ],
            'hyphenated key' => [
                ['aria-describedby' => 'desc'],
                [],
                ' aria-describedby="desc"',
                'Should return the attribute value after setting it.',
            ],
            'integer' => [
                ['aria-value' => 42],
                [],
                ' aria-value="42"',
                'Should return the attribute value after setting it.',
            ],
            'mixed string and closure' => [
                [
                    'aria-label' => 'Close',
                    'aria-controls' => static fn(): string => 'modal-1',
                ],
                [],
                ' aria-label="Close" aria-controls="modal-1"',
                "Should set multiple 'aria' attributes with mixed string and closure values.",
            ],
            'string' => [
                ['aria-label' => 'Close'],
                [],
                ' aria-label="Close"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                [
                    'aria-label' => new class implements Stringable {
                        public function __toString(): string
                        {
                            return 'stringable-value';
                        }
                    },
                ],
                [],
                ' aria-label="stringable-value"',
                'Should return the attribute value after setting it.',
            ],
            'unset with null' => [
                ['aria-label' => null],
                [],
                '',
                "Should unset the 'aria-label' attribute when 'null' is provided after a value.",
            ],
            'without prefix' => [
                ['label' => 'Close'],
                [],
                ' aria-label="Close"',
                "Should add the 'aria-' prefix to keys when setting attributes.",
            ],
        ];
    }

    /**
     * @phpstan-return array<
     *   string,
     *   array{string|UnitEnum, scalar|Stringable|UnitEnum|null|Closure(): mixed, mixed[], string},
     * >
     */
    public static function value(): array
    {
        $stringable = new class implements Stringable {
            public function __toString(): string
            {
                return 'stringable-value';
            }
        };

        return [
            'boolean false' => [
                'aria-pressed',
                false,
                ['aria-pressed' => 'false'],
                'Should return the attribute value after setting it.',
            ],
            'boolean true' => [
                'aria-pressed',
                true,
                ['aria-pressed' => 'true'],
                'Should return the attribute value after setting it.',
            ],
            'closure with array' => [
                'aria-controls',
                static fn(): array => ['key' => 'value'],
                ['aria-controls' => ['key' => 'value']],
                'Should return the attribute value after setting it.',
            ],
            'closure with boolean false' => [
                'aria-pressed',
                static fn(): bool => false,
                ['aria-pressed' => 'false'],
                'Should return the attribute value after setting it.',
            ],
            'closure with boolean true' => [
                'aria-pressed',
                static fn(): bool => true,
                ['aria-pressed' => 'true'],
                'Should return the attribute value after setting it.',
            ],
            'closure with empty string' => [
                'aria-label',
                static fn(): string => '',
                ['aria-label' => ''],
                'Should return the attribute value after setting it.',
            ],
            'closure with enum' => [
                'aria-size',
                static fn(): BackedInteger => BackedInteger::VALUE,
                ['aria-size' => BackedInteger::VALUE],
                'Should return the attribute value after setting it.',
            ],
            'closure with float' => [
                'aria-value',
                static fn(): float => 0.42,
                ['aria-value' => 0.42],
                'Should return the attribute value after setting it.',
            ],
            'closure with integer' => [
                'aria-value',
                static fn(): int => 42,
                ['aria-value' => 42],
                'Should return the attribute value after setting it.',
            ],
            'closure with null' => [
                'aria-label',
                static fn(): string|null => null,
                [],
                'Should return the attribute value after setting it.',
            ],
            'closure with string' => [
                'aria-label',
                static fn(): string => 'Close',
                ['aria-label' => 'Close'],
                'Should return the attribute value after setting it.',
            ],
            'empty string' => [
                'aria-label',
                '',
                ['aria-label' => ''],
                'Should return an empty string when setting an empty string.',
            ],
            'enum key' => [
                BackedString::VALUE,
                'polite',
                ['aria-value' => 'polite'],
                'Should return the attribute value after setting it.',
            ],
            'enum value' => [
                'aria-size',
                BackedInteger::VALUE,
                ['aria-size' => BackedInteger::VALUE],
                'Should return the attribute value after setting it.',
            ],
            'float' => [
                'aria-value',
                0.42,
                ['aria-value' => 0.42],
                'Should return the attribute value after setting it.',
            ],
            'hyphenated key' => [
                'aria-describedby',
                'desc',
                ['aria-describedby' => 'desc'],
                'Should return the attribute value after setting it.',
            ],
            'integer' => [
                'aria-value',
                42,
                ['aria-value' => 42],
                'Should return the attribute value after setting it.',
            ],
            'mixed string and closure' => [
                'aria-controls',
                static fn(): string => 'modal-1',
                ['aria-controls' => 'modal-1'],
                'Should return the attribute value after setting it.',
            ],
            'string' => [
                'aria-label',
                'Close',
                ['aria-label' => 'Close'],
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                'aria-label',
                $stringable,
                ['aria-label' => $stringable],
                'Should return the attribute value after setting it.',
            ],
            'unset with null' => [
                'aria-label',
                null,
                [],
                "Should unset the 'aria-label' attribute when 'null' is provided after a value.",
            ],
            'without prefix' => [
                'label',
                'Close',
                ['aria-label' => 'Close'],
                "Should add the 'aria-' prefix to keys when setting attributes.",
            ],
        ];
    }

    /**
     * @phpstan-return array<string, array{mixed[], mixed[], string}>
     */
    public static function values(): array
    {
        $stringable = new class implements Stringable {
            public function __toString(): string
            {
                return 'stringable-value';
            }
        };

        return [
            'boolean false' => [
                ['aria-pressed' => false],
                ['aria-pressed' => 'false'],
                'Should return the attribute value after setting it.',
            ],
            'boolean true' => [
                ['aria-pressed' => true],
                ['aria-pressed' => 'true'],
                'Should return the attribute value after setting it.',
            ],
            'closure with array' => [
                ['aria-controls' => static fn(): array => ['key' => 'value']],
                ['aria-controls' => ['key' => 'value']],
                'Should return the attribute value after setting it.',
            ],
            'closure with boolean false' => [
                ['aria-pressed' => static fn(): bool => false],
                ['aria-pressed' => 'false'],
                'Should return the attribute value after setting it.',
            ],
            'closure with boolean true' => [
                ['aria-pressed' => static fn(): bool => true],
                ['aria-pressed' => 'true'],
                'Should return the attribute value after setting it.',
            ],
            'closure with empty string' => [
                ['aria-label' => static fn(): string => ''],
                ['aria-label' => ''],
                'Should return the attribute value after setting it.',
            ],
            'closure with enum' => [
                ['aria-size' => static fn(): BackedInteger => BackedInteger::VALUE],
                ['aria-size' => BackedInteger::VALUE],
                'Should return the attribute value after setting it.',
            ],
            'closure with float' => [
                ['aria-value' => static fn(): float => 0.42],
                ['aria-value' => 0.42],
                'Should return the attribute value after setting it.',
            ],
            'closure with integer' => [
                ['aria-value' => static fn(): int => 42],
                ['aria-value' => 42],
                'Should return the attribute value after setting it.',
            ],
            'closure with null' => [
                ['aria-label' => static fn(): string|null => null],
                [],
                'Should return the attribute value after setting it.',
            ],
            'closure with string' => [
                ['aria-label' => static fn(): string => 'Close'],
                ['aria-label' => 'Close'],
                'Should return the attribute value after setting it.',
            ],
            'empty string' => [
                ['aria-label' => ''],
                ['aria-label' => ''],
                'Should return an empty string when setting an empty string.',
            ],
            'enum value' => [
                ['aria-size' => BackedInteger::VALUE],
                ['aria-size' => BackedInteger::VALUE],
                'Should return the attribute value after setting it.',
            ],
            'float' => [
                ['aria-value' => 0.42],
                ['aria-value' => 0.42],
                'Should return the attribute value after setting it.',
            ],
            'hyphenated key' => [
                ['aria-describedby' => 'desc'],
                ['aria-describedby' => 'desc'],
                'Should return the attribute value after setting it.',
            ],
            'integer' => [
                ['aria-value' => 42],
                ['aria-value' => 42],
                'Should return the attribute value after setting it.',
            ],
            'mixed string and closure' => [
                [
                    'aria-label' => 'Close',
                    'aria-controls' => static fn(): string => 'modal-1',
                ],
                [
                    'aria-label' => 'Close',
                    'aria-controls' => 'modal-1',
                ],
                "Should set multiple 'aria' attributes with mixed string and closure values.",
            ],
            'string' => [
                ['aria-label' => 'Close'],
                ['aria-label' => 'Close'],
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                ['aria-label' => $stringable],
                ['aria-label' => $stringable],
                'Should return the attribute value after setting it.',
            ],
            'unset with null' => [
                ['aria-label' => null],
                [],
                "Should unset the 'aria-label' attribute when 'null' is provided after a value.",
            ],
            'without prefix' => [
                ['label' => 'Close'],
                ['aria-label' => 'Close'],
                "Should add the 'aria-' prefix to keys when setting attributes.",
            ],
        ];
    }
}
