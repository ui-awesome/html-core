<?php

declare(strict_types=1);

namespace uiawesome\html\core\contracts\form;

use uiawesome\html\core\contracts\RenderableInterface;
use uiawesome\theme\ThemeableInterface;

/**
 * Defines the contract for form control elements (inputs, selects, textareas, etc.).
 *
 * Combines rendering capability with attribute management, providing the minimal interface needed for field wrappers
 * to configure and render form controls.
 */
interface FormControlInterface extends RenderableInterface, ThemeableInterface {}
