<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support\Stub;

use UIAwesome\Html\Core\Element\BaseBlock;
use UIAwesome\Html\Interop\Lists;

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
    protected function getTag(): Lists
    {
        return Lists::LI;
    }
}
