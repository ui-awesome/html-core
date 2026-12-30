<?php

declare(strict_types=1);

namespace uiawesome\html\core\element;

use BackedEnum;
use Override;
use uiawesome\html\core\attribute\global\HasGlobalAttributes;
use uiawesome\html\core\base\BaseTag;
use uiawesome\html\core\Html;

/**
 * Provides the base implementation for void HTML elements.
 *
 * Subclasses return a {@see BackedEnum} tag and inherit attribute handling for rendering through
 * {@see Html::void()}.
 *
 * @see https://developer.mozilla.org/en-US/docs/Glossary/Void_element
 */
abstract class BaseVoid extends BaseTag
{
    use HasGlobalAttributes;

    /**
     * Returns the tag instance representing the void element.
     *
     * @return BackedEnum Tag instance for the void element.
     */
    abstract protected function getTag(): BackedEnum;

    /**
     * Renders the void element.
     *
     * @return string Rendered HTML for the void element.
     */
    #[Override]
    protected function run(): string
    {
        return Html::void($this->getTag(), $this->getAttributes());
    }
}
