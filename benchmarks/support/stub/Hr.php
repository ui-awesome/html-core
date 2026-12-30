<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

use Override;
use uiawesome\html\core\element\BaseVoid;
use uiawesome\html\core\interop\Voids;

/**
 * Void element for the benchmark corpus that renders the `<hr>` tag.
 */
final class Hr extends BaseVoid
{
    /**
     * Returns the tag enumeration for the `<hr>` element.
     *
     * @return Voids Tag enumeration instance for `<hr>`.
     */
    #[Override]
    protected function getTag(): Voids
    {
        return Voids::HR;
    }
}
