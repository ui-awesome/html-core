<?php

declare(strict_types=1);

namespace uiawesome\html\core\event;

/**
 * Provides a pre-render lifecycle hook.
 */
trait HasBeforeRun
{
    /**
     * Validates state before rendering.
     *
     * @return bool Returns `true` to continue rendering, or `false` to skip rendering.
     */
    protected function beforeRun(): bool
    {
        return true;
    }
}
