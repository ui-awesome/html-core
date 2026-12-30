<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

/**
 * Stub for an enum of language tags that an application declares.
 */
enum Locale: string
{
    /**
     * English.
     */
    case ENGLISH = 'en';

    /**
     * Spanish.
     */
    case SPANISH = 'es';
}
