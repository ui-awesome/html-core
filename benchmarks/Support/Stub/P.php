<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support\Stub;

use UIAwesome\Html\Core\Element\BaseBlock;
use UIAwesome\Html\Interop\Block;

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
    protected function getTag(): Block
    {
        return Block::P;
    }
}
