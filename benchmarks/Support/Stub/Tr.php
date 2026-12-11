<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support\Stub;

use UIAwesome\Html\Core\Element\BaseBlock;
use UIAwesome\Html\Interop\Table;

/**
 * Block element for the benchmark corpus that renders the `<tr>` tag.
 */
final class Tr extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<tr>` element.
     *
     * @return Table Tag enumeration instance for `<tr>`.
     */
    protected function getTag(): Table
    {
        return Table::TR;
    }
}
