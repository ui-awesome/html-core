<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Lists;

/**
 * Block element for the benchmark corpus that renders the `<ul>` tag.
 */
final class Ul extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<ul>` element.
     *
     * @return Lists Tag enumeration instance for `<ul>`.
     */
    #[Override]
    protected function getTag(): Lists
    {
        return Lists::UL;
    }
}
