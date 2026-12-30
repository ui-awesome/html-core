<?php

declare(strict_types=1);

namespace uiawesome\html\core\exception;

use function sprintf;

/**
 * Represents error message templates for library exceptions.
 *
 * Use {@see Message::getMessage()} to format the template with `sprintf()` arguments.
 */
enum Message: string
{
    /**
     * Error when an element that needs a closing tag is rendered as a void element.
     *
     * Format: "Element '<%s>' is not void and needs a closing tag; render it with 'Html::element()'."
     */
    case ELEMENT_IS_NOT_VOID = "Element '<%s>' is not void and needs a closing tag; render it with 'Html::element()'.";

    /**
     * Error when there is a class mismatch on `end()` call.
     *
     * Format: "Mismatched '%s::end()' call, got '%s'."
     */
    case TAG_CLASS_MISMATCH_ON_END = "Mismatched '%s::end()' call, got '%s'.";

    /**
     * Error when `tag()` receives arguments, which PHP would otherwise ignore.
     *
     * Format: "'%s::tag()' takes no arguments; call the setters of the returned tag instead."
     */
    case TAG_TAKES_NO_ARGUMENTS = "'%s::tag()' takes no arguments; call the setters of the returned tag instead.";

    /**
     * Error when an unexpected `end()` call is made without a matching `begin()`.
     *
     * Format: "Unexpected '%s::end()' call, a matching 'begin()' is not found."
     */
    case UNEXPECTED_END_CALL_NO_BEGIN = "Unexpected '%s::end()' call, a matching 'begin()' is not found.";

    /**
     * Error when a void element is rendered with content or a closing tag.
     *
     * Format: "Void element '<%s>' has no content and no closing tag; render it with 'Html::void()'."
     */
    case VOID_ELEMENT_HAS_NO_CONTENT = "Void element '<%s>' has no content and no closing tag; render it with "
        . "'Html::void()'.";

    /**
     * Returns the formatted message string for the error case.
     *
     * @param int|string ...$argument Values to insert into the message template.
     *
     * @return string Formatted error message with interpolated arguments.
     */
    public function getMessage(int|string ...$argument): string
    {
        return sprintf($this->value, ...$argument);
    }
}
