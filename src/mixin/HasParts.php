<?php

declare(strict_types=1);

namespace uiawesome\html\core\mixin;

use BackedEnum;
use Override;
use uiawesome\html\core\base\BaseTag;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\Inline;
use uiawesome\html\helper\Attributes;
use uiawesome\theme\Theme;
use UnitEnum;

use function array_slice;
use function count;

/**
 * Provides the attributes of the elements inside a tag, which are the parts that a {@see Theme} answers for.
 *
 * @phpstan-require-extends BaseTag
 */
trait HasParts
{
    /**
     * Attributes of the caller for the parts, in the order of the calls, indexed by the name of the part.
     *
     * @phpstan-var array<string, list<mixed[]>>
     */
    protected array $parts = [];

    /**
     * Returns the attributes of an element: those of the theme, then its own, then those of the caller.
     *
     * @param array $parts Parts that the element represents, in order.
     * @param array $own Attributes that the element needs to work, which a theme cannot replace.
     * @param array ...$caller Attributes of the caller for this element only.
     *
     * @return array HTML attributes, empty when nobody sets any.
     *
     * @phpstan-param list<UnitEnum> $parts
     * @phpstan-param mixed[] $own
     * @phpstan-param mixed[] ...$caller
     *
     * @phpstan-return mixed[]
     */
    protected function attributesOf(array $parts, array $own = [], array ...$caller): array
    {
        $layers = [$own];

        foreach ($parts as $part) {
            $layers = [
                ...$layers,
                ...$this->parts[$part->name] ?? [],
            ];
        }

        return Attributes::merge($this->theme?->attributes($parts) ?? [], ...$layers, ...$caller);
    }

    /**
     * Returns this tag with the answers of its theme, where the caller also wins over what a recipe sets on a part.
     *
     * @return static Themed tag, or the same instance when it has no parts to ask for.
     */
    #[Override]
    protected function withTheme(): static
    {
        $themed = parent::withTheme();

        if ($themed->parts !== $this->parts) {
            foreach ($this->parts as $name => $layers) {
                // a recipe appends its attributes to those of the caller
                $themed->parts[$name] = [...array_slice($themed->parts[$name] ?? [], count($layers)), ...$layers];
            }
        }

        return $themed;
    }

    /**
     * Wraps content in an element that exists only to be styled.
     *
     * @param BackedEnum $tag Tag of the element.
     * @param array $attributes Attributes of the element.
     * @param string $content Content to wrap.
     *
     * @return string Element, or the content alone when it is empty or the element has no attributes.
     *
     * @phpstan-param mixed[] $attributes
     */
    protected static function wrap(BackedEnum $tag, array $attributes, string $content): string
    {
        return match (true) {
            $attributes === [], $content === '' => $content,
            $tag instanceof Inline => Html::inline($tag, $content, $attributes, encode: false),
            default => Html::element($tag, $content, $attributes, encode: false),
        };
    }
}
