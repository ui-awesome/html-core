<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support\Stub;

/**
 * String-backed component identifiers that {@see Theme} and {@see ComponentFactory} resolve.
 */
enum ComponentName: string
{
    /**
     * Alert block, rendered by {@see Alert}.
     */
    case ALERT = 'alert';

    /**
     * Badge, rendered by {@see Span}.
     */
    case BADGE = 'badge';

    /**
     * Button link, rendered by {@see A}.
     */
    case BUTTON = 'button';

    /**
     * Text control of a form field, rendered by {@see InputText}.
     */
    case FIELD_CONTROL_TEXT = 'field.control.text';

    /**
     * Notice, whose recipe calls methods that only some components have.
     */
    case NOTICE = 'notice';
}
