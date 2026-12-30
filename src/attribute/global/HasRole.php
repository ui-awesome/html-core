<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\{GlobalAttribute, Role};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `role` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/Accessibility/ARIA/Reference/Roles
 */
trait HasRole
{
    /**
     * Sets the `role` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value ARIA role, or several roles in order of preference separated by
     * spaces, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `role` attribute.
     *
     * {@see Role} for the WAI-ARIA roles.
     */
    public function role(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::ROLES, GlobalAttribute::ROLE);

        return $this->addAttribute(GlobalAttribute::ROLE, $value);
    }
}
