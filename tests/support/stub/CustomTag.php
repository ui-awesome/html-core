<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

/**
 * Stub for the tags that an application declares in its own enum.
 */
enum CustomTag: string
{
    /**
     * Void element that {@see \uiawesome\html\core\interop\Voids} also declares.
     */
    case IMAGE = 'img';

    /**
     * Custom element.
     */
    case WIDGET = 'app-widget';
}
