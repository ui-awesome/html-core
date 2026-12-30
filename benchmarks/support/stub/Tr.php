<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Table;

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
    #[Override]
    protected function getTag(): Table
    {
        return Table::TR;
    }
}
