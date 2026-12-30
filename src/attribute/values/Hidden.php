<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\values;

/**
 * Represents values for the HTML `hidden` global attribute.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Global_attributes/hidden
 */
enum Hidden: string
{
    /**
     * `hidden` — The element is not rendered.
     */
    case HIDDEN = 'hidden';

    /**
     * `until-found` — The element is not rendered until find-in-page or fragment navigation reveals its content.
     */
    case UNTIL_FOUND = 'until-found';
}
