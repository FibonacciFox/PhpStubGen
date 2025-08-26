<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.SpinEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides data for the Spinner.Spin event.
 */
class SpinEventArgs extends \Avalonia\Interactivity\RoutedEventArgs
{
    /**
     * @var \Avalonia\Controls\SpinDirection
     * Gets the SpinDirection for the spin that has been initiated by the end-user.
     */
    public $Direction;

    /**
     * @var bool
     * Get or set whether the spin event originated from a mouse wheel event.
     */
    public $UsingMouseWheel;

}
