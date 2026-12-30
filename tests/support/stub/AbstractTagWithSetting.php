<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

use Override;
use uiawesome\html\core\element\BaseInline;

/**
 * Stub for a base tag that keeps a setting in a private property.
 */
abstract class AbstractTagWithSetting extends BaseInline
{
    private string $note = '';

    public function note(string $value): static
    {
        $new = clone $this;
        $new->note = $value;

        return $new;
    }

    #[Override]
    protected function run(): string
    {
        return parent::run() . $this->note;
    }
}
