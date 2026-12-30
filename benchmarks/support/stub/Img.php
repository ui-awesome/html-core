<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

use Override;
use Stringable;
use uiawesome\html\core\element\BaseVoid;
use uiawesome\html\core\interop\Voids;

/**
 * Void element for the benchmark corpus that renders the `<img>` tag.
 */
final class Img extends BaseVoid
{
    /**
     * Sets the `alt` attribute.
     *
     * @param string|Stringable|null $value Alternative text, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `alt` attribute.
     */
    public function alt(string|Stringable|null $value): static
    {
        return $this->addAttribute('alt', $value);
    }

    /**
     * Sets the `height` attribute.
     *
     * @param int|string|null $value Height in pixels, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `height` attribute.
     */
    public function height(int|string|null $value): static
    {
        return $this->addAttribute('height', $value);
    }

    /**
     * Sets the `src` attribute.
     *
     * @param string|Stringable|null $value Image URL, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `src` attribute.
     */
    public function src(string|Stringable|null $value): static
    {
        return $this->addAttribute('src', $value);
    }

    /**
     * Sets the `width` attribute.
     *
     * @param int|string|null $value Width in pixels, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `width` attribute.
     */
    public function width(int|string|null $value): static
    {
        return $this->addAttribute('width', $value);
    }

    /**
     * Returns the tag enumeration for the `<img>` element.
     *
     * @return Voids Tag enumeration instance for `<img>`.
     */
    #[Override]
    protected function getTag(): Voids
    {
        return Voids::IMG;
    }
}
