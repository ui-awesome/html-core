<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Block element for the benchmark corpus that renders the `<div>` tag with the inherited lifecycle hooks.
 */
final class Div extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<div>` element.
     *
     * @return Block Tag enumeration instance for `<div>`.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::DIV;
    }
}
