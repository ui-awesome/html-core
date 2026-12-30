<?php

declare(strict_types=1);

namespace uiawesome\html\core\element;

use uiawesome\html\core\attribute\global\HasGlobalAttributes;

/**
 * Provides the base implementation for block HTML elements.
 *
 * Subclasses return a `BackedEnum` tag and inherit attribute and content handling.
 *
 * @see https://developer.mozilla.org/en-US/docs/Glossary/Block-level_content.
 */
abstract class BaseBlock extends BaseContainer
{
    use HasGlobalAttributes;
}
