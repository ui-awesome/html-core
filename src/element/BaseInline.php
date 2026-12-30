<?php

declare(strict_types=1);

namespace uiawesome\html\core\element;

use BackedEnum;
use Override;
use uiawesome\html\core\attribute\global\HasGlobalAttributes;
use uiawesome\html\core\base\BaseTag;
use uiawesome\html\core\contracts\element\ContentInterface;
use uiawesome\html\core\element\concern\HasElementBuilder;
use uiawesome\html\core\mixin\{HasContent, HasPrefixCollection, HasSuffixCollection, HasTemplate};

/**
 * Provides the base implementation for inline HTML elements.
 *
 * Subclasses return a {@see BackedEnum} tag and can compose prefix, tag, and suffix output via templates.
 *
 * @see https://developer.mozilla.org/en-US/docs/Glossary/Inline-level_content
 */
abstract class BaseInline extends BaseTag implements ContentInterface
{
    use HasContent;
    use HasElementBuilder;
    use HasGlobalAttributes;
    use HasPrefixCollection;
    use HasSuffixCollection;
    use HasTemplate;

    /**
     * Returns the tag instance representing the inline element.
     *
     * @return BackedEnum Tag instance for the inline element.
     */
    abstract protected function getTag(): BackedEnum;

    /**
     * Renders the inline element with its prefix and suffix.
     *
     * @return string Rendered HTML for the inline element.
     */
    #[Override]
    protected function run(): string
    {
        return $this->buildElement($this->getContent());
    }
}
