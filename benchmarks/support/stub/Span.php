<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

use Override;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;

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
    #[Override]
    protected function getTag(): Inline
    {
        return Inline::SPAN;
    }
}
