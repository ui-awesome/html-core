<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Lists;

/**
 * Block element for the benchmark corpus that renders the `<li>` tag.
 */
final class Li extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<li>` element.
     *
     * @return Lists Tag enumeration instance for `<li>`.
     */
    #[Override]
    protected function getTag(): Lists
    {
        return Lists::LI;
    }
}
