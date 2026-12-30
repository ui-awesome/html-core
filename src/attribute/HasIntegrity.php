<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `integrity` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Attributes/integrity
 * @see https://developer.mozilla.org/en-US/docs/Web/Security/Subresource_Integrity
 */
trait HasIntegrity
{
    /**
     * Sets the `integrity` attribute.
     *
     * Provides the Subresource Integrity hash for the resource.
     *
     * @param string|Stringable|UnitEnum|null $value Base64 digests prefixed with 'sha256-', 'sha384-' or 'sha512-' and
     * separated by spaces, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `integrity` attribute.
     */
    public function integrity(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::INTEGRITY_METADATA, Attribute::INTEGRITY);

        return $this->addAttribute(Attribute::INTEGRITY, $value);
    }
}
