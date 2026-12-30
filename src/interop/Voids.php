<?php

declare(strict_types=1);

namespace uiawesome\html\core\interop;

/**
 * Represents void (self-closing) HTML element tag names as a backed string enum.
 *
 * @see https://developer.mozilla.org/en-US/docs/Glossary/Void_element
 */
enum Voids: string
{
    /**
     * Case for the `<area>` HTML tag.
     *
     * Categorized as flow, phrasing content.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/area
     */
    case AREA = 'area';

    /**
     * Case for the `<br>` HTML tag.
     *
     * Categorized as flow, palpable, phrasing content.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/br
     */
    case BR = 'br';

    /**
     * Case for the `<col>` HTML tag.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/col
     */
    case COL = 'col';

    /**
     * Case for the `<embed>` HTML tag.
     *
     * Categorized as flow, embedded, interactive, palpable, and phrasing content.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/embed
     */
    case EMBED = 'embed';

    /**
     * Case for the `<hr>` HTML tag.
     *
     * Categorized as flow content.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/hr
     */
    case HR = 'hr';

    /**
     * Case for the `<img>` HTML tag.
     *
     * Categorized as flow, embedded, palpable, and phrasing content.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/img
     */
    case IMG = 'img';

    /**
     * Case for the `<input>` HTML tag.
     *
     * Categorized as flow, form-associated, interactive, palpable, and phrasing content.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input
     */
    case INPUT = 'input';

    /**
     * Case for the `<param>` HTML tag.
     *
     * Categorized as metadata content.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/param
     */
    case PARAM = 'param';

    /**
     * Case for the `<source>` HTML tag.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/source
     */
    case SOURCE = 'source';

    /**
     * Case for the `<track>` HTML tag.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/track
     */
    case TRACK = 'track';

    /**
     * Case for the `<wbr>` HTML tag.
     *
     * Categorized as flow, phrasing content.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/wbr
     */
    case WBR = 'wbr';
}
