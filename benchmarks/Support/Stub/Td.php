<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support\Stub;

use UIAwesome\Html\Core\Element\BaseBlock;
use UIAwesome\Html\Interop\Table;

/**
 * Block element for the benchmark corpus that renders the `<td>` tag.
 */
final class Td extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<td>` element.
     *
     * @return Table Tag enumeration instance for `<td>`.
     */
    protected function getTag(): Table
    {
        return Table::TD;
    }
}
