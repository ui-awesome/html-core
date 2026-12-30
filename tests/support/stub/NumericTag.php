<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

/**
 * Stub for an integer-backed enum, which cannot name an element.
 */
enum NumericTag: int
{
    /**
     * Case without a tag name.
     */
    case ONE = 1;
}
