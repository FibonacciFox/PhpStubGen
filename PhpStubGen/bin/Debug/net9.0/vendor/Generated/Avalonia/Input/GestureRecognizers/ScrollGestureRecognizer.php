<?php
declare(strict_types=1);

namespace Avalonia\Input\GestureRecognizers;

/**
 * Stub generated from .NET type Avalonia.Input.GestureRecognizers.ScrollGestureRecognizer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ScrollGestureRecognizer extends \Avalonia\Input\GestureRecognizers\GestureRecognizer
{
    /**
     * @var bool
     * Gets or sets a value indicating whether the content can be scrolled horizontally.
     */
    public $CanHorizontallyScroll;

    /**
     * @var bool
     * Gets or sets a value indicating whether the content can be scrolled vertically.
     */
    public $CanVerticallyScroll;

    /**
     * @var bool
     * Gets or sets whether the gesture should include inertia in it's behavior.
     */
    public $IsScrollInertiaEnabled;

    /**
     * @var int
     * Gets or sets a value indicating the distance the pointer moves before scrolling is started
     */
    public $ScrollStartDistance;

}
