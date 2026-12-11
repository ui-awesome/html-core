<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Tests\Provider;

/**
 * Data provider for {@see \UIAwesome\Html\Core\Tests\Element\ElementBuilderTest} test cases.
 */
final class ElementBuilderProvider
{
    /**
     * Content placed in the `{tag}` position of the default template, keyed by what it contains.
     *
     * @phpstan-return array<string, array{string}>
     */
    public static function contents(): array
    {
        return [
            'blank line' => ["alpha\n\nbeta"],
            'carriage return' => ["alpha\rbeta"],
            'CRLF' => ["alpha\r\nbeta"],
            'empty' => [''],
            'leading and trailing line breaks' => ["\nalpha\n"],
            'line break' => ["alpha\nbeta"],
            'literal backslash n' => ['alpha\nbeta'],
            'only a line break' => ["\n"],
            'prefix token' => ['{prefix}'],
            'suffix token' => ['alpha{suffix}beta'],
            'tag token' => ['{tag}'],
            'token on its own line' => ["{prefix}\n{tag}\n{suffix}"],
            'whitespace' => [' '],
        ];
    }
}
