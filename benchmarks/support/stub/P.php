<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Block element for the benchmark corpus that renders the `<p>` tag.
 */
final class P extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<p>` element.
     *
     * @return Block Tag enumeration instance for `<p>`.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::P;
    }
}
