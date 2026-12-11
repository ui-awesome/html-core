<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support\Stub;

use UIAwesome\Html\Core\Element\BaseBlock;
use UIAwesome\Html\Interop\Block;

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
    protected function getTag(): Block
    {
        return Block::DIV;
    }
}
