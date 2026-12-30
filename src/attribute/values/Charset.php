<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\values;

/**
 * Represents the only character encoding that the HTML `charset` attribute can declare.
 *
 * @see https://html.spec.whatwg.org/multipage/semantics.html#attr-meta-charset
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/meta#charset
 */
enum Charset: string
{
    /**
     * `utf-8` — Unicode UTF-8 encoding.
     */
    case UTF_8 = 'utf-8';
}
