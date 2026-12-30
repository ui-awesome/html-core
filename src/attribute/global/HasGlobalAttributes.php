<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use uiawesome\html\core\mixin\HasAttributes;

/**
 * Provides the setters of the attributes that every HTML element accepts.
 *
 * @mixin HasAttributes
 *
 * @see https://html.spec.whatwg.org/multipage/dom.html#global-attributes
 */
trait HasGlobalAttributes
{
    use CanBeHidden;
    use HasAccesskey;
    use HasAutocapitalize;
    use HasAutocorrect;
    use HasContentEditable;
    use HasDir;
    use HasDraggable;
    use HasInputMode;
    use HasMicroData;
    use HasNonce;
    use HasPopover;
    use HasSharedAttributes;
    use HasSpellcheck;
    use HasTitle;
    use HasTranslate;
}
