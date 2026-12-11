<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support\Stub;

use UIAwesome\Html\Core\Element\BaseVoid;
use UIAwesome\Html\Interop\Voids;

/**
 * Void element for the benchmark corpus that renders the `<hr>` tag.
 */
final class Hr extends BaseVoid
{
    /**
     * Returns the tag enumeration for the `<hr>` element.
     *
     * @return Voids Tag enumeration instance for `<hr>`.
     */
    protected function getTag(): Voids
    {
        return Voids::HR;
    }
}
