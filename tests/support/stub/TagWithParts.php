<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

use Override;
use uiawesome\html\core\base\BaseTag;
use uiawesome\html\core\interop\{Block, Inline};
use uiawesome\html\core\mixin\HasParts;
use UnitEnum;

/**
 * Stub for a component: a text in a `<span>`, which the parts `TABLE` and `TABLE_STRIPED` style, and a `<div>`.
 */
final class TagWithParts extends BaseTag
{
    use HasParts;

    /**
     * Markup inside both elements.
     */
    private string $markup = '<b>Text</b>';

    /**
     * Sets the markup inside both elements.
     *
     * @param string $value Markup.
     *
     * @return static New instance with the markup.
     */
    public function markup(string $value): static
    {
        $new = clone $this;
        $new->markup = $value;

        return $new;
    }

    /**
     * Adds attributes to a part.
     *
     * @param UnitEnum $part Part to configure.
     * @param array $attributes HTML attributes.
     *
     * @return static New instance with the attributes.
     *
     * @phpstan-param mixed[] $attributes
     */
    public function part(UnitEnum $part, array $attributes): static
    {
        $new = clone $this;
        $new->parts[$part->name][] = $attributes;

        return $new;
    }

    /**
     * Renders the text inside the elements that have attributes.
     *
     * @return string Rendered markup.
     */
    #[Override]
    protected function run(): string
    {
        return self::wrap(
            Block::DIV,
            $this->attributes,
            self::wrap(
                Inline::SPAN,
                $this->attributesOf([Part::TABLE, Part::TABLE_STRIPED], ['lang' => 'en']),
                $this->markup,
            ),
        );
    }
}
