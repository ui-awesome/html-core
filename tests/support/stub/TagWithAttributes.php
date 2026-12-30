<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

use BackedEnum;
use Override;
use uiawesome\html\core\attribute\{
    HasAs,
    HasCharset,
    HasCrossorigin,
    HasDecoding,
    HasFetchpriority,
    HasHreflang,
    HasHttpEquiv,
    HasImageSizes,
    HasImageSrcSet,
    HasLabel,
    HasName,
    HasReferrerpolicy,
    HasSrc,
    HasTarget,
    HasType,
};
use uiawesome\html\core\element\BaseVoid;
use uiawesome\html\core\interop\Voids;

/**
 * Stub for a void tag with the setters of attributes that belong to different elements.
 */
final class TagWithAttributes extends BaseVoid
{
    use HasAs;
    use HasCharset;
    use HasCrossorigin;
    use HasDecoding;
    use HasFetchpriority;
    use HasHreflang;
    use HasHttpEquiv;
    use HasImageSizes;
    use HasImageSrcSet;
    use HasLabel;
    use HasName;
    use HasReferrerpolicy;
    use HasSrc;
    use HasTarget;
    use HasType;

    /**
     * Returns the tag enumeration for the `<hr>` element.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return Voids::HR;
    }
}
