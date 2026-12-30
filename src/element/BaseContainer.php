<?php

declare(strict_types=1);

namespace uiawesome\html\core\element;

use BackedEnum;
use Fiber;
use LogicException;
use Override;
use RuntimeException;
use stdClass;
use uiawesome\html\core\attribute\global\HasSharedAttributes;
use uiawesome\html\core\base\BaseTag;
use uiawesome\html\core\contracts\element\ContentInterface;
use uiawesome\html\core\exception\Message;
use uiawesome\html\core\Html;
use uiawesome\html\core\mixin\HasContent;
use WeakMap;

use function array_key_last;
use function array_pop;
use function count;
use function in_array;

/**
 * Provides the base implementation for elements with content, which render at once or around the output between
 * {@see BaseContainer::begin()} and {@see BaseContainer::end()}.
 *
 * Has only the attributes that HTML and SVG share. Extend {@see BaseBlock} for an HTML element.
 */
abstract class BaseContainer extends BaseTag implements ContentInterface
{
    use HasContent;
    use HasSharedAttributes;

    /**
     * Stores the sentinel object for the main execution context.
     */
    private static stdClass|null $mainThread = null;
    /**
     * Stores end operations while their lifecycle hooks and rendering execute.
     *
     * @phpstan-var WeakMap<object, static[]>|null
     */
    private static WeakMap|null $rendering = null;
    /**
     * Stores per-context begin/end stacks.
     *
     * @phpstan-var WeakMap<object, static[]>|null
     */
    private static WeakMap|null $stack = null;

    /**
     * Returns the tag instance representing the element.
     *
     * @return BackedEnum Tag instance for the element.
     */
    abstract protected function getTag(): BackedEnum;

    /**
     * Starts begin/end rendering for this instance.
     *
     * @return string Opening tag string for the element.
     */
    final public function begin(): string
    {
        $tag = $this->withTheme();

        $renderBegin = $tag->runBegin();

        $key = self::getContextId();

        $storage = self::$stack ??= new WeakMap();
        $stack = $storage[$key] ?? [];
        $stack[] = $tag;
        $storage[$key] = $stack;

        return $renderBegin;
    }

    /**
     * Ends the most recent begin/end rendering for the current class.
     *
     * @throws LogicException if no matching `begin()` call is found.
     * @throws RuntimeException if the tag class does not match the expected type.
     *
     * @return string Rendered HTML tag string.
     */
    final public static function end(): string
    {
        $key = self::getContextId();

        $storage = self::$stack ??= new WeakMap();
        $stack = $storage[$key] ?? [];

        if ($stack === []) {
            throw new LogicException(
                Message::UNEXPECTED_END_CALL_NO_BEGIN->getMessage(static::class),
            );
        }

        $lastIndex = array_key_last($stack);

        /**
         * @var static $tag
         */
        $tag = $stack[$lastIndex];

        $tagClass = $tag::class;

        if ($tagClass !== static::class) {
            throw new RuntimeException(
                Message::TAG_CLASS_MISMATCH_ON_END->getMessage($tagClass, static::class),
            );
        }

        array_pop($stack);

        if ($stack === []) {
            unset($storage[$key]);
        } else {
            $storage[$key] = $stack;
        }

        $rendering = self::$rendering ??= new WeakMap();
        $frames = $rendering[$key] ?? [];
        $frames[] = $tag;
        $rendering[$key] = $frames;

        try {
            return $tag->render();
        } finally {
            $frames = $rendering[$key];

            array_pop($frames);

            if ($frames === []) {
                unset($rendering[$key]);
            } else {
                $rendering[$key] = $frames;
            }
        }
    }

    /**
     * Indicates whether this instance has an open or closing operation in the current context.
     */
    protected function isBeginExecuted(): bool
    {
        if (count(self::$stack ?? []) === 0 && count(self::$rendering ?? []) === 0) {
            // Equivalent mutant: with no operation in any context, the lookups below return `false` as well.
            // @infection-ignore ReturnRemoval
            return false;
        }

        $key = self::getContextId();

        return in_array($this, self::$stack[$key] ?? [], true)
            || in_array($this, self::$rendering[$key] ?? [], true);
    }

    /**
     * Renders the element.
     *
     * @return string Rendered element, or its closing tag in begin/end rendering.
     */
    #[Override]
    protected function run(): string
    {
        if ($this->isBeginExecuted() === false) {
            return Html::element($this->getTag(), $this->getContent(), $this->getAttributes(), encode: false);
        }

        return Html::end($this->getTag());
    }

    /**
     * Returns the opening tag for begin/end rendering.
     *
     * @return string Opening tag for the element.
     */
    protected function runBegin(): string
    {
        return Html::begin($this->getTag(), $this->getAttributes());
    }

    /**
     * Returns the identifier for the current execution context.
     *
     * @phpstan-return Fiber<mixed, mixed, mixed, mixed>|stdClass
     */
    private static function getContextId(): Fiber|stdClass
    {
        return Fiber::getCurrent() ?? self::$mainThread ??= new stdClass();
    }
}
