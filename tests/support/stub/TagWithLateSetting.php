<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

use BackedEnum;
use Override;
use ReflectionProperty;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;

/**
 * Stub for an inline tag with a setting that has no value until the caller gives one.
 */
final class TagWithLateSetting extends BaseInline
{
    private string $note = '';

    public function note(string $value): static
    {
        $new = clone $this;
        $new->note = $value;

        return $new;
    }

    #[Override]
    protected function getTag(): BackedEnum
    {
        return Inline::SPAN;
    }

    /**
     * Leaves the setting without a value, as a property that is declared without a default.
     */
    #[Override]
    protected function loadDefault(): static
    {
        unset($this->note);

        return $this;
    }

    #[Override]
    protected function run(): string
    {
        $note = new ReflectionProperty($this, 'note');

        return parent::run() . ($note->isInitialized($this) ? $this->note : '');
    }
}
