<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support\Stub;

use UIAwesome\Html\Core\Element\BaseInline;
use UIAwesome\Html\Interop\Inline;

/**
 * Inline element for the benchmark corpus that renders the `<span>` tag with its prefix and suffix template.
 */
final class Span extends BaseInline
{
    /**
     * Returns the tag enumeration for the `<span>` element.
     *
     * @return Inline Tag enumeration instance for `<span>`.
     */
    protected function getTag(): Inline
    {
        return Inline::SPAN;
    }

    /**
     * Renders the `<span>` element with its content, prefix and suffix.
     *
     * @return string Rendered HTML for the `<span>` element.
     */
    protected function run(): string
    {
        return $this->buildElement($this->getContent());
    }
}
