<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.ScrollBar
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A scrollbar control.
 */
class ScrollBar extends \Avalonia\Controls\Primitives\RangeBase
{
    /**
     * @var float
     * Gets or sets the amount of the scrollable content that is currently visible.
     */
    public $ViewportSize;

    /**
     * @var \Avalonia\Controls\Primitives\ScrollBarVisibility
     * Gets or sets a value that indicates whether the scrollbar should hide itself when it is not needed.
     */
    public $Visibility;

    /**
     * @var \Avalonia\Layout\Orientation
     * Gets or sets the orientation of the scrollbar.
     */
    public $Orientation;

    /**
     * @var bool
     * Gets a value that indicates whether the scrollbar is expanded.
     */
    public $IsExpanded;

    /**
     * @var bool
     * Gets a value that indicates whether the scrollbar can hide itself when user is not interacting with it.
     */
    public $AllowAutoHide;

    /**
     * @var \System\TimeSpan
     * Gets a value that determines how long will be the hide delay after user stops interacting with the scrollbar.
     */
    public $HideDelay;

    /**
     * @var \System\TimeSpan
     * Gets a value that determines how long will be the show delay when user starts interacting with the scrollbar.
     */
    public $ShowDelay;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Scroll->add(callable $callback);
     */
    public $Scroll;

}
