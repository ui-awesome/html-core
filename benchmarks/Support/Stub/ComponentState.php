<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support\Stub;

/**
 * String-backed component states that {@see Theme} reads from the component context.
 */
enum ComponentState: string
{
    /**
     * The component is active.
     */
    case ACTIVE = 'active';

    /**
     * The alert can be dismissed.
     */
    case DISMISSIBLE = 'dismissible';

    /**
     * The form control holds an invalid value.
     */
    case INVALID = 'invalid';

    /**
     * The badge has rounded ends.
     */
    case PILL = 'pill';
}
