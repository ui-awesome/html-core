<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use Stringable;
use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `content` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Attributes/content
 */
trait HasContent
{
    /**
     * Sets the `content` attribute.
     *
     * Defines the metadata value for the current `name` or `http-equiv` entry.
     *
     * @param string|Stringable|UnitEnum|null $value Metadata content value, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `content` attribute.
     */
    public function content(string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(Attribute::CONTENT, $value);
    }
}
