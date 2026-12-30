<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\EnumeratedAttributeTest} test cases.
 */
final class EnumeratedAttributeProvider
{
    /**
     * @phpstan-return iterable<string, array{string, string}>
     */
    public static function keywordsInAnotherCase(): iterable
    {
        yield 'as' => [
            'as',
            'Image',
        ];
        yield 'autocapitalize' => [
            'autocapitalize',
            'Words',
        ];
        yield 'autocorrect' => [
            'autocorrect',
            'OFF',
        ];
        yield 'blocking' => [
            'blocking',
            'Render',
        ];
        yield 'charset' => [
            'charset',
            'UTF-8',
        ];
        yield 'contenteditable' => [
            'contenteditable',
            'TRUE',
        ];
        yield 'crossorigin' => [
            'crossorigin',
            'Anonymous',
        ];
        yield 'decoding' => [
            'decoding',
            'ASYNC',
        ];
        yield 'dir' => [
            'dir',
            'RTL',
        ];
        yield 'draggable' => [
            'draggable',
            'TRUE',
        ];
        yield 'fetchpriority' => [
            'fetchpriority',
            'High',
        ];
        yield 'hidden' => [
            'hidden',
            'Until-Found',
        ];
        yield 'http-equiv' => [
            'http-equiv',
            'Content-Security-Policy',
        ];
        yield 'inputmode' => [
            'inputmode',
            'Numeric',
        ];
        yield 'popover' => [
            'popover',
            'Manual',
        ];
        yield 'referrerpolicy' => [
            'referrerpolicy',
            'No-Referrer',
        ];
        yield 'spellcheck' => [
            'spellcheck',
            'FALSE',
        ];
        yield 'translate' => [
            'translate',
            'NO',
        ];
        yield 'type' => [
            'type',
            'Email',
        ];
    }
}
