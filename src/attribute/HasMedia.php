<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use Stringable;
use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `media` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Attributes/media
 */
trait HasMedia
{
    /**
     * Sets the `media` attribute.
     *
     * Specifies the media query for the linked resource.
     *
     * @param string|Stringable|UnitEnum|null $value Media query, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `media` attribute.
     */
    public function media(string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(Attribute::MEDIA, $value);
    }
}
