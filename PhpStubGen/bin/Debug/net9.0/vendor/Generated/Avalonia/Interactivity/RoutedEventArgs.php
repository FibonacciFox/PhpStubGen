<?php
declare(strict_types=1);

namespace Avalonia\Interactivity;

/**
 * Stub generated from .NET type Avalonia.Interactivity.RoutedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides state information and data specific to a routed event.
 */
class RoutedEventArgs extends \System\EventArgs
{
    /**
     * @var bool
     * Gets or sets a value indicating whether the routed event has already been handled.
     */
    public $Handled;

    /**
     * @var \Avalonia\Interactivity\RoutedEvent
     * Gets or sets the routed event associated with these event args.
     */
    public $RoutedEvent;

    /**
     * @var \Avalonia\Interactivity\RoutingStrategies
     * Gets or sets the routing strategy (direct, bubbling, or tunneling) of the routed event.
     */
    public $Route;

    /**
     * @var \System\Object
     * Gets or sets the source object that raised the routed event.
     */
    public $Source;

}
