<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\tests\provider\attribute\EnumeratedAttributeProvider;
use uiawesome\html\core\attribute\{
    HasAs,
    HasBlocking,
    HasCharset,
    HasCrossorigin,
    HasDecoding,
    HasFetchpriority,
    HasHttpEquiv,
    HasReferrerpolicy,
    HasType,
};
use uiawesome\html\core\attribute\global\{
    CanBeHidden,
    HasAutocapitalize,
    HasAutocorrect,
    HasContentEditable,
    HasDir,
    HasDraggable,
    HasInputMode,
    HasPopover,
    HasSpellcheck,
    HasTranslate,
};
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\helper\Attributes;

/**
 * Unit tests for the setters of enumerated attributes, whose keywords are ASCII case-insensitive.
 */
#[Group('attribute')]
final class EnumeratedAttributeTest extends TestCase
{
    #[DataProviderExternal(EnumeratedAttributeProvider::class, 'keywordsInAnotherCase')]
    public function testRenderKeywordInTheGivenCase(string $attribute, string $value): void
    {
        $instance = new class {
            use CanBeHidden;
            use HasAs;
            use HasAttributes;
            use HasAutocapitalize;
            use HasAutocorrect;
            use HasBlocking;
            use HasCharset;
            use HasContentEditable;
            use HasCrossorigin;
            use HasDecoding;
            use HasDir;
            use HasDraggable;
            use HasFetchpriority;
            use HasHttpEquiv;
            use HasInputMode;
            use HasPopover;
            use HasReferrerpolicy;
            use HasSpellcheck;
            use HasTranslate;
            use HasType;

            public function set(string $attribute, string $value): static
            {
                return match ($attribute) {
                    'as' => $this->as($value),
                    'autocapitalize' => $this->autocapitalize($value),
                    'autocorrect' => $this->autocorrect($value),
                    'blocking' => $this->blocking($value),
                    'charset' => $this->charset($value),
                    'contenteditable' => $this->contentEditable($value),
                    'crossorigin' => $this->crossorigin($value),
                    'decoding' => $this->decoding($value),
                    'dir' => $this->dir($value),
                    'draggable' => $this->draggable($value),
                    'fetchpriority' => $this->fetchpriority($value),
                    'hidden' => $this->hidden($value),
                    'http-equiv' => $this->httpEquiv($value),
                    'inputmode' => $this->inputMode($value),
                    'popover' => $this->popover($value),
                    'referrerpolicy' => $this->referrerpolicy($value),
                    'spellcheck' => $this->spellcheck($value),
                    'translate' => $this->translate($value),
                    default => $this->type($value),
                };
            }
        };

        self::assertSame(
            " {$attribute}=\"{$value}\"",
            Attributes::render($instance->set($attribute, $value)->getAttributes()),
            'Valid keyword must render unchanged.',
        );
    }
}
