<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.CalendarButton
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a button on a .
 */
class CalendarButton extends \Avalonia\Controls\Button
{
    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the left mouse button is pressed (or when the tip of the stylus touches the tablet PC) while the mouse pointer is over a UIElement.
     * Use: $hook = $this->CalendarLeftMouseButtonDown->add(callable $callback);
     */
    public $CalendarLeftMouseButtonDown;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the left mouse button is released (or the tip of the stylus is removed from the tablet PC) while the mouse (or the stylus) is over a UIElement (or while a UIElement holds mouse capture).
     * Use: $hook = $this->CalendarLeftMouseButtonUp->add(callable $callback);
     */
    public $CalendarLeftMouseButtonUp;

}
