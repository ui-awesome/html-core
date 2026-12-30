<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

use BackedEnum;
use Override;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;

/**
 * Stub for an inline tag implementation.
 *
 * Supplies a minimal {@see BaseInline} implementation that always resolves to the `<span>` tag, supporting
 * deterministic assertions in unit tests involving inline element rendering.
 */
final class TagInline extends BaseInline
{
    /**
     * Returns the tag enumeration for the `<span>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<span>`.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return Inline::SPAN;
    }
}
