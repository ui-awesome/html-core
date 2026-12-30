<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

use Override;
use Stringable;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;

/**
 * Inline element for the benchmark corpus that renders the `<label>` tag with its prefix and suffix template.
 */
final class Label extends BaseInline
{
    /**
     * Sets the `for` attribute.
     *
     * @param string|Stringable|null $value ID of the labeled control, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `for` attribute.
     */
    public function for(string|Stringable|null $value): static
    {
        return $this->addAttribute('for', $value);
    }

    /**
     * Returns the tag enumeration for the `<label>` element.
     *
     * @return Inline Tag enumeration instance for `<label>`.
     */
    #[Override]
    protected function getTag(): Inline
    {
        return Inline::LABEL;
    }
}
