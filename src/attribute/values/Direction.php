<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\values;

/**
 * Represents values for the HTML `dir` global attribute.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/dir
 */
enum Direction: string
{
    /**
     * Let the user agent decide.
     *
     * It uses a basic algorithm as it parses the characters inside the element to determine the directionality.
     *
     * usually based on the first character with strong directionality.
     */
    case AUTO = 'auto';

    /**
     * Left-to-right text direction.
     *
     * Used for languages that are written from the left to the right (for example, English, Spanish, French).
     */
    case LTR = 'ltr';

    /**
     * Right-to-left text direction.
     *
     * Used for languages that are written from the right to the left (for example, Arabic, Hebrew, Persian).
     */
    case RTL = 'rtl';
}
