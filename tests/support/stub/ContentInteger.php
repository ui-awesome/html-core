<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

/**
 * Enum fixture for encoded element content.
 */
enum ContentInteger: int
{
    /**
     * Negative value.
     */
    case NEGATIVE = -7;

    /**
     * Positive value.
     */
    case POSITIVE = 42;

    /**
     * Zero, which must not count as empty content.
     */
    case ZERO = 0;
}
