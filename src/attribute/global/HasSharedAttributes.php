<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use uiawesome\html\core\mixin\HasAttributes;

/**
 * Provides the setters of the attributes that every HTML element and every SVG element accept.
 *
 * @mixin HasAttributes
 *
 * @see https://html.spec.whatwg.org/multipage/dom.html#global-attributes
 * @see https://www.w3.org/TR/SVG2/struct.html#CommonAttributes
 */
trait HasSharedAttributes
{
    use CanBeAutofocus;
    use HasAria;
    use HasClass;
    use HasData;
    use HasEvents;
    use HasId;
    use HasLang;
    use HasRole;
    use HasStyle;
    use HasTabindex;
}
