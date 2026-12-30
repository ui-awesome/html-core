<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\mixin;

use Override;
use Stringable;
use uiawesome\html\core\tests\support\stub\{ContentInteger, ContentString, ContentUnit};
use UnitEnum;

/**
 * Data provider for encoded content normalization and regression tests.
 */
final class ContentValueProvider
{
    /**
     * @return array<string, array{list<string|Stringable|UnitEnum>, string}>
     */
    public static function values(): array
    {
        return [
            'empty string enum' => [
                [ContentString::EMPTY],
                '',
            ],
            'empty string' => [
                [''],
                '',
            ],
            'entities string enum' => [
                [ContentString::ENTITIES],
                '&amp;amp; &amp;#60; &amp;quot;',
            ],
            'entities string' => [
                ['&amp; &#60; &quot;'],
                '&amp;amp; &amp;#60; &amp;quot;',
            ],
            'HTML string enum' => [
                [ContentString::HTML],
                '&lt;b title="value"&gt;&amp; \'quoted\'&lt;/b&gt;',
            ],
            'HTML string' => [
                ['<b title="value">& \'quoted\'</b>'],
                '&lt;b title="value"&gt;&amp; \'quoted\'&lt;/b&gt;',
            ],
            'mixed arguments' => [
                [
                    ContentString::HTML,
                    '|',
                    ContentInteger::ZERO,
                    ContentString::EMPTY,
                    ContentUnit::GUIDANCE,
                    self::stringable(),
                ],
                '&lt;b title="value"&gt;&amp; \'quoted\'&lt;/b&gt;|0GUIDANCE&lt;i&gt;&amp;amp;&lt;/i&gt;',
            ],
            'negative integer enum' => [
                [ContentInteger::NEGATIVE],
                '-7',
            ],
            'no arguments' => [
                [],
                '',
            ],
            'positive integer enum' => [
                [ContentInteger::POSITIVE],
                '42',
            ],
            'pure enum' => [
                [ContentUnit::GUIDANCE],
                'GUIDANCE',
            ],
            'string enum' => [
                [ContentString::TEXT],
                'message',
            ],
            'Stringable' => [
                [self::stringable()],
                '&lt;i&gt;&amp;amp;&lt;/i&gt;',
            ],
            'Unicode string enum' => [
                [ContentString::UNICODE],
                "a\u{00F1}o \u{4E16}\u{754C}",
            ],
            'Unicode string' => [
                ["a\u{00F1}o \u{4E16}\u{754C}"],
                "a\u{00F1}o \u{4E16}\u{754C}",
            ],
            'zero integer enum' => [
                [ContentInteger::ZERO],
                '0',
            ],
            'zero string enum' => [
                [ContentString::ZERO],
                '0',
            ],
            'zero string' => [
                ['0'],
                '0',
            ],
        ];
    }

    private static function stringable(): Stringable
    {
        return new class implements Stringable {
            #[Override]
            public function __toString(): string
            {
                return '<i>&amp;</i>';
            }
        };
    }
}
