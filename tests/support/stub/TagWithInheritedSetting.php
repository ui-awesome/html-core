<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

use BackedEnum;
use Override;
use uiawesome\html\core\interop\Inline;

/**
 * Stub for an inline tag whose setting is a private property of its parent class.
 */
final class TagWithInheritedSetting extends AbstractTagWithSetting
{
    #[Override]
    protected function getTag(): BackedEnum
    {
        return Inline::SPAN;
    }
}
