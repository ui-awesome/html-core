<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support\Stub;

use Stringable;
use UIAwesome\Html\Core\Element\BaseInline;
use UIAwesome\Html\Interop\Inline;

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
    protected function getTag(): Inline
    {
        return Inline::A;
    }

    /**
     * Renders the `<a>` element with its content, prefix and suffix.
     *
     * @return string Rendered HTML for the `<a>` element.
     */
    protected function run(): string
    {
        return $this->buildElement($this->getContent());
    }
}
