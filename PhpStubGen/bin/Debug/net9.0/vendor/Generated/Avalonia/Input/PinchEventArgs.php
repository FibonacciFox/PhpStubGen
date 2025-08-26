<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.PinchEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PinchEventArgs extends \Avalonia\Interactivity\RoutedEventArgs
{
    /**
     * @var float
     */
    public $Scale;

    /**
     * @var \Avalonia\Point
     */
    public $ScaleOrigin;

    /**
     * @var float
     * Gets the angle of the pinch gesture, in degrees.
     */
    public $Angle;

    /**
     * @var float
     * Gets the difference from the previous and current pinch angle.
     */
    public $AngleDelta;

}
