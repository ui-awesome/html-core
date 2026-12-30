<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

/**
 * Stub for the parts of a widget that a theme answers for.
 */
enum Part
{
    /**
     * Part whose markup needs more than attributes.
     */
    case DROPDOWN;

    /**
     * Table element.
     */
    case TABLE;

    /**
     * Table with alternating row backgrounds.
     */
    case TABLE_STRIPED;
}
