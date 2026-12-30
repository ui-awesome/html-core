<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

use BackedEnum;
use Override;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;

/**
 * Stub for an inline tag with a setting whose hooks store another value than the one they give.
 */
final class TagWithHookedSetting extends BaseInline
{
    private float $width = 0 {
        get => $this->width / 100;
        set => $value * 100;
    }

    public function width(float $value): static
    {
        $new = clone $this;
        $new->width = $value;

        return $new;
    }

    #[Override]
    protected function getTag(): BackedEnum
    {
        return Inline::SPAN;
    }

    #[Override]
    protected function run(): string
    {
        return parent::run() . $this->width;
    }
}
