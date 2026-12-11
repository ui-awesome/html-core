<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support\Stub;

use UIAwesome\Html\Core\Element\BaseBlock;
use UIAwesome\Html\Interop\Lists;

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
    protected function getTag(): Lists
    {
        return Lists::UL;
    }
}
