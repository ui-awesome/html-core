<?php

declare(strict_types=1);

namespace uiawesome\html\core\element;

use BackedEnum;
use uiawesome\html\core\attribute\{CanBeDisabled, HasControlName, HasForm, HasType};
use uiawesome\html\core\attribute\global\HasGlobalAttributes;
use uiawesome\html\core\base\BaseTag;
use uiawesome\html\core\contracts\form\FormControlInterface;
use uiawesome\html\core\element\concern\HasElementBuilder;
use uiawesome\html\core\mixin\{HasPrefixCollection, HasSuffixCollection, HasTemplate};

/**
 * Provides the base implementation for input elements.
 *
 * Builds input markup with attribute traits and template-driven prefix and suffix composition.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/input
 */
abstract class BaseInput extends BaseTag implements FormControlInterface
{
    use CanBeDisabled;
    use HasControlName;
    use HasElementBuilder;
    use HasForm;
    use HasGlobalAttributes;
    use HasPrefixCollection;
    use HasSuffixCollection;
    use HasTemplate;
    use HasType;

    /**
     * Returns the tag instance representing the void element.
     *
     * @return BackedEnum Tag instance for the void element.
     */
    abstract protected function getTag(): BackedEnum;
}
