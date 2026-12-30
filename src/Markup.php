<?php

declare(strict_types=1);

namespace uiawesome\html\core;

use Override;
use uiawesome\html\core\contracts\RenderableInterface;

/**
 * Represents trusted markup where a renderable is expected, such as the label or the icon of a component.
 *
 * It encodes and checks nothing: the markup reaches the page as given. Purify markup that comes from people first, with
 * `ui-awesome/html-purifier`, or with `ui-awesome/svg-sanitizer` for an image.
 */
final readonly class Markup implements RenderableInterface
{
    /**
     * Creates the renderable.
     *
     * @param string $html Trusted markup.
     */
    public function __construct(private string $html) {}

    /**
     * Returns the markup unchanged.
     *
     * @return string Trusted markup.
     */
    #[Override]
    public function __toString(): string
    {
        return $this->html;
    }

    /**
     * Returns the markup unchanged.
     *
     * @return string Trusted markup.
     */
    #[Override]
    public function render(): string
    {
        return $this->html;
    }
}
