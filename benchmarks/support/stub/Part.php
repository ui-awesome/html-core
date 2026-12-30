<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

/**
 * Parts of the benchmark components and of a benchmark table, answered by {@see Theme}.
 */
enum Part
{
    /**
     * Alert about an error.
     */
    case ALERT_DANGER;

    /**
     * Alert with a close button.
     */
    case ALERT_DISMISSIBLE;

    /**
     * Alert in the primary color.
     */
    case ALERT_PRIMARY;

    /**
     * Alert about a completed action.
     */
    case ALERT_SUCCESS;

    /**
     * Alert about a risk.
     */
    case ALERT_WARNING;

    /**
     * Badge in the dark color.
     */
    case BADGE_DARK;

    /**
     * Badge in the information color.
     */
    case BADGE_INFO;

    /**
     * Badge in the light color.
     */
    case BADGE_LIGHT;

    /**
     * Badge with round ends.
     */
    case BADGE_PILL;

    /**
     * Badge in the primary color.
     */
    case BADGE_PRIMARY;

    /**
     * Badge in the secondary color.
     */
    case BADGE_SECONDARY;

    /**
     * Button in its pressed state.
     */
    case BUTTON_ACTIVE;

    /**
     * Large button.
     */
    case BUTTON_LARGE;

    /**
     * Button with a border in the danger color.
     */
    case BUTTON_OUTLINE_DANGER;

    /**
     * Button with a border in the primary color.
     */
    case BUTTON_OUTLINE_PRIMARY;

    /**
     * Small button.
     */
    case BUTTON_SMALL;

    /**
     * Button in the success color.
     */
    case BUTTON_SUCCESS;

    /**
     * Card, which the theme does not answer for.
     */
    case CARD;

    /**
     * Form control whose value failed validation.
     */
    case CONTROL_INVALID;

    /**
     * Small form control.
     */
    case CONTROL_SMALL;

    /**
     * Text input with its label.
     */
    case CONTROL_TEXT;

    /**
     * Table element.
     */
    case TABLE;

    /**
     * Cell with a number.
     */
    case TABLE_CELL_NUMERIC;

    /**
     * Table with alternating row backgrounds.
     */
    case TABLE_STRIPED;

    /**
     * Container of related buttons.
     */
    case TOOLBAR;
}
