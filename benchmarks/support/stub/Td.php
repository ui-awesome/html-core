<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Table;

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
    #[Override]
    protected function getTag(): Table
    {
        return Table::TD;
    }
}
