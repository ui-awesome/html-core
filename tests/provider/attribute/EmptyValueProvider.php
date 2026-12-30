<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

use Closure;
use Stringable;
use uiawesome\html\core\tests\support\stub\{ContentString, TagWithAttributes};

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\EmptyValueTest} test cases.
 *
 * The providers of the other setters have the empty string among their values.
 */
final class EmptyValueProvider
{
    /**
     * Attributes that accept an empty string, which renders only where it has a meaning.
     *
     * @phpstan-return array<string, array{Closure(TagWithAttributes): TagWithAttributes, string}>
     */
    public static function accepted(): array
    {
        return [
            'label' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->label(''), '<hr>'],
            'lang enum' => [
                static fn(TagWithAttributes $tag): TagWithAttributes => $tag->lang(ContentString::EMPTY),
                '<hr lang="">',
            ],
            'lang stringable' => [
                static fn(TagWithAttributes $tag): TagWithAttributes => $tag->lang(self::emptyStringable()),
                '<hr lang="">',
            ],
        ];
    }

    /**
     * Attributes whose specification requires a number or at least one character, and those that take a keyword.
     *
     * @phpstan-return array<string, array{Closure(TagWithAttributes): TagWithAttributes, string}>
     */
    public static function rejected(): array
    {
        return [
            'as' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->as(''), 'as'],
            'autocapitalize' => [
                static fn(TagWithAttributes $tag): TagWithAttributes => $tag->autocapitalize(''),
                'autocapitalize',
            ],
            'autocorrect' => [
                static fn(TagWithAttributes $tag): TagWithAttributes => $tag->autocorrect(''),
                'autocorrect',
            ],
            'charset' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->charset(''), 'charset'],
            'contenteditable' => [
                static fn(TagWithAttributes $tag): TagWithAttributes => $tag->contentEditable(''),
                'contenteditable',
            ],
            'crossorigin' => [
                static fn(TagWithAttributes $tag): TagWithAttributes => $tag->crossorigin(''),
                'crossorigin',
            ],
            'decoding' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->decoding(''), 'decoding'],
            'dir' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->dir(''), 'dir'],
            'dir enum' => [
                static fn(TagWithAttributes $tag): TagWithAttributes => $tag->dir(ContentString::EMPTY),
                'dir',
            ],
            'draggable' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->draggable(''), 'draggable'],
            'fetchpriority' => [
                static fn(TagWithAttributes $tag): TagWithAttributes => $tag->fetchpriority(''),
                'fetchpriority',
            ],
            'hidden' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->hidden(''), 'hidden'],
            'hreflang' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->hreflang(''), 'hreflang'],
            'http-equiv' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->httpEquiv(''), 'http-equiv'],
            'id' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->id(''), 'id'],
            'id stringable' => [
                static fn(TagWithAttributes $tag): TagWithAttributes => $tag->id(self::emptyStringable()),
                'id',
            ],
            'imagesizes' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->imagesizes(''), 'imagesizes'],
            'imagesrcset' => [
                static fn(TagWithAttributes $tag): TagWithAttributes => $tag->imagesrcset(''),
                'imagesrcset',
            ],
            'inputmode' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->inputMode(''), 'inputmode'],
            'itemprop' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->itemProp(''), 'itemprop'],
            'itemtype' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->itemType(''), 'itemtype'],
            'name' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->name(''), 'name'],
            'popover' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->popover(''), 'popover'],
            'popover enum' => [
                static fn(TagWithAttributes $tag): TagWithAttributes => $tag->popover(ContentString::EMPTY),
                'popover',
            ],
            'referrerpolicy' => [
                static fn(TagWithAttributes $tag): TagWithAttributes => $tag->referrerpolicy(''),
                'referrerpolicy',
            ],
            'role' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->role(''), 'role'],
            'spellcheck' => [
                static fn(TagWithAttributes $tag): TagWithAttributes => $tag->spellcheck(''),
                'spellcheck',
            ],
            'src' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->src(''), 'src'],
            'tabindex' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->tabIndex(''), 'tabindex'],
            'target' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->target(''), 'target'],
            'translate' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->translate(''), 'translate'],
            'type' => [static fn(TagWithAttributes $tag): TagWithAttributes => $tag->type(''), 'type'],
        ];
    }

    private static function emptyStringable(): Stringable
    {
        return new class implements Stringable {
            public function __toString(): string
            {
                return '';
            }
        };
    }
}
