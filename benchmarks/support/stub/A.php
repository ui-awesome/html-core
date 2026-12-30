<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

use Override;
use Stringable;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;

/**
 * Inline element for the benchmark corpus that renders the `<a>` tag with its prefix and suffix template.
 */
final class A extends BaseInline
{
    /**
     * Sets the `href` attribute.
     *
     * @param string|Stringable|null $value Link target, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `href` attribute.
     */
    public function href(string|Stringable|null $value): static
    {
        return $this->addAttribute('href', $value);
    }

    /**
     * Returns the tag enumeration for the `<a>` element.
     *
     * @return Inline Tag enumeration instance for `<a>`.
     */
    #[Override]
    protected function getTag(): Inline
    {
        return Inline::A;
    }
}
