<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

use BackedEnum;
use Override;
use uiawesome\html\core\element\BaseVoid;
use uiawesome\html\core\interop\Voids;

/**
 * Stub for a void tag implementation.
 *
 * Supplies a minimal {@see BaseVoid} implementation that always resolves to the `<hr>` tag, supporting deterministic
 * assertions in unit tests involving void element rendering.
 */
final class TagVoid extends BaseVoid
{
    /**
     * Returns the tag enumeration for the `<hr>` element.
     *
     * Provides the tag enumeration instance used by the base void element to determine the tag name to render.
     *
     * @return BackedEnum Tag enumeration instance for `<hr>`.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return Voids::HR;
    }
}
