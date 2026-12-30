<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Block, Inline};

use function strrpos;
use function substr_replace;

/**
 * Block element for the benchmark corpus that renders the `<div>` tag through custom lifecycle hooks.
 *
 * {@see Alert::beforeRun()} skips an alert without content outside begin/end rendering, and {@see Alert::afterRun()}
 * inserts a close button before the closing tag of a dismissible alert.
 */
final class Alert extends BaseBlock
{
    /**
     * Attributes of the close button of a dismissible alert.
     */
    private const array CLOSE_BUTTON_ATTRIBUTES = [
        'type' => 'button',
        'class' => 'btn-close',
        'aria-label' => 'Close',
    ];

    /**
     * Whether the alert renders a close button.
     */
    private bool $dismissible = false;

    /**
     * Sets whether the alert renders a close button.
     *
     * @param bool $value `true` to render the close button, `false` otherwise.
     *
     * @return static New instance with the updated dismissible state.
     */
    public function dismissible(bool $value): static
    {
        $new = clone $this;
        $new->dismissible = $value;

        return $new;
    }

    /**
     * Inserts the close button before the closing tag of a dismissible alert.
     *
     * @param string $result Rendered HTML output of the alert.
     *
     * @return string Rendered HTML output, with the close button when the alert is dismissible.
     */
    #[Override]
    protected function afterRun(string $result): string
    {
        $position = strrpos($result, '</div>');

        if ($this->dismissible === false || $position === false) {
            return $result;
        }

        return substr_replace(
            $result,
            Html::inline(Inline::BUTTON, '', self::CLOSE_BUTTON_ATTRIBUTES, encode: false) . "\n",
            $position,
            0,
        );
    }

    /**
     * Skips an alert that has no content, unless it is rendered with begin/end.
     *
     * @return bool `true` to render the alert, `false` to skip it.
     */
    #[Override]
    protected function beforeRun(): bool
    {
        return $this->getContent() !== '' || $this->isBeginExecuted();
    }

    /**
     * Returns the tag enumeration for the `<div>` element.
     *
     * @return Block Tag enumeration instance for `<div>`.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::DIV;
    }
}
