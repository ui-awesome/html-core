<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider;

use Closure;
use uiawesome\html\core\tests\support\stub\{TagBlock, TagInline, TagInput, TagVoid};

/**
 * Data provider for {@see \uiawesome\html\core\tests\element\GlobalAttributesTest} test cases.
 *
 * Provides one call for each global attribute of the HTML standard that has a setter.
 *
 * @phpstan-type Tag TagBlock|TagInline|TagInput|TagVoid
 */
final class GlobalAttributesProvider
{
    /**
     * @phpstan-return array<string, array{Closure(Tag): Tag, string}>
     */
    public static function setters(): array
    {
        return [
            'accesskey' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->accesskey('s'), ' accesskey="s"'],
            'aria' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->addAriaAttribute('label', 'Save'), ' aria-label="Save"'],
            'autocapitalize' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->autocapitalize('words'), ' autocapitalize="words"'],
            'autocorrect' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->autocorrect('off'), ' autocorrect="off"'],
            'autofocus' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->autofocus(true), ' autofocus'],
            'class' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->class('primary'), ' class="primary"'],
            'contenteditable' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->contentEditable(true), ' contenteditable="true"'],
            'data' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->addDataAttribute('id', 1), ' data-id="1"'],
            'dir' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->dir('rtl'), ' dir="rtl"'],
            'draggable' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->draggable(true), ' draggable="true"'],
            'event' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->addEvent('click', 'save()'), ' onclick="save()"'],
            'hidden' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->hidden(true), ' hidden'],
            'id' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->id('save'), ' id="save"'],
            'inputmode' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->inputMode('numeric'), ' inputmode="numeric"'],
            'itemid' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->itemId('urn:isbn:1'), ' itemid="urn:isbn:1"'],
            'itemprop' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->itemProp('name'), ' itemprop="name"'],
            'itemref' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->itemRef('price'), ' itemref="price"'],
            'itemscope' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->itemScope(true), ' itemscope'],
            'itemtype' => [
                static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->itemType('https://schema.org/Book'),
                ' itemtype="https://schema.org/Book"',
            ],
            'lang' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->lang('eu'), ' lang="eu"'],
            'nonce' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->nonce('abc'), ' nonce="abc"'],
            'popover' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->popover('manual'), ' popover="manual"'],
            'role' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->role('button'), ' role="button"'],
            'spellcheck' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->spellcheck(false), ' spellcheck="false"'],
            'style' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->style('color: red'), " style='color: red'"],
            'tabindex' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->tabIndex(-1), ' tabindex="-1"'],
            'title' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->title('Save'), ' title="Save"'],
            'translate' => [static fn(TagBlock|TagInline|TagInput|TagVoid $tag): TagBlock|TagInline|TagInput|TagVoid => $tag->translate(false), ' translate="no"'],
        ];
    }
}
