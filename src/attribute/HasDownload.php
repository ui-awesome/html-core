<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use Stringable;
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `download` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/a#download
 */
trait HasDownload
{
    /**
     * Sets the `download` attribute.
     *
     * Controls whether the linked resource is treated as a download.
     *
     * @param bool|string|Stringable|UnitEnum|null $value Download flag or suggested filename; use `true` to enable
     * downloads without a filename, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `download` attribute.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/a#download
     */
    public function download(bool|string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(ElementAttribute::DOWNLOAD, $value);
    }
}
