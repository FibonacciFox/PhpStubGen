<?php
declare(strict_types=1);

namespace Avalonia\Animation;

/**
 * Stub generated from .NET type Avalonia.Animation.TransitionBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines how a property should be animated using a transition.
 */
abstract class TransitionBase extends \Avalonia\AvaloniaObject implements \Avalonia\Animation\ITransition
{
    /**
     * @var \System\TimeSpan
     * Gets or sets the duration of the transition.
     */
    public $Duration;

    /**
     * @var \System\TimeSpan
     * Gets or sets delay before starting the transition.
     */
    public $Delay;

    /**
     * @var \Avalonia\Animation\Easings\Easing
     * Gets the easing class to be used.
     */
    public $Easing;

    /**
     * @var \Avalonia\AvaloniaProperty
     */
    public $Property;

    /**
     * @return \Avalonia\AvaloniaProperty
     */
    public function get_Property() {}

    /**
     * @param \Avalonia\AvaloniaProperty $value
     * @return void
     */
    public function set_Property($value) {}

}
