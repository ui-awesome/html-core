<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Tests\Support\Stub;

/**
 * Stub for a class that is not a tag and whose constructor is not public.
 */
final class PrivateConstructorComponent
{
    /**
     * Prevents instantiation from outside the class.
     */
    private function __construct() {}
}
