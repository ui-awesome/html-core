<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support\Stub;

use InvalidArgumentException;
use UIAwesome\Html\Core\Base\BaseTag;
use UIAwesome\Html\Core\Config\ComponentContext;
use UIAwesome\Html\Core\Factory\ComponentFactoryInterface;

use function sprintf;

/**
 * Component factory for the benchmark corpus that creates the element of each {@see ComponentName} through `tag()`.
 */
final readonly class ComponentFactory implements ComponentFactoryInterface
{
    /**
     * Creates the element of the component of the context.
     *
     * @param ComponentContext $context Semantic component context.
     *
     * @throws InvalidArgumentException if the component has no element.
     *
     * @return BaseTag Created element.
     */
    public function create(ComponentContext $context): BaseTag
    {
        return match ($context->component) {
            ComponentName::ALERT->value => Alert::tag(),
            ComponentName::BADGE->value => Span::tag(),
            ComponentName::BUTTON->value => A::tag(),
            ComponentName::FIELD_CONTROL_TEXT->value => InputText::tag(),
            default => throw new InvalidArgumentException(
                sprintf('Component "%s" has no element.', $context->component),
            ),
        };
    }
}
