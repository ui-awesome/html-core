<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

/**
 * Enum fixture for encoded element content.
 */
enum ContentString: string
{
    /**
     * Empty content.
     */
    case EMPTY = '';

    /**
     * Text that already has character references.
     */
    case ENTITIES = '&amp; &#60; &quot;';

    /**
     * Element with an attribute, an ampersand and both quotes.
     */
    case HTML = '<b title="value">& \'quoted\'</b>';

    /**
     * Text without special characters.
     */
    case TEXT = 'message';

    /**
     * Text with characters outside ASCII.
     */
    case UNICODE = "a\u{00F1}o \u{4E16}\u{754C}";

    /**
     * Zero as a string, which must not count as empty content.
     */
    case ZERO = '0';
}
