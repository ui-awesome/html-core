<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support\Stub;

use Stringable;
use UIAwesome\Html\Core\Element\BaseInline;
use UIAwesome\Html\Interop\Inline;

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
    protected function getTag(): Inline
    {
        return Inline::LABEL;
    }

    /**
     * Renders the `<label>` element with its content, prefix and suffix.
     *
     * @return string Rendered HTML for the `<label>` element.
     */
    protected function run(): string
    {
        return $this->buildElement($this->getContent());
    }
}
