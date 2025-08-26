<?php
declare(strict_types=1);

namespace Avalonia\Interactivity;

/**
 * Stub generated from .NET type Avalonia.Interactivity.Interactive
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for objects that raise routed events.
 */
class Interactive extends \Avalonia\Layout\Layoutable
{
    /**
     * Adds a handler for the specified routed event.
     * @param \Avalonia\Interactivity\RoutedEvent $routedEvent The routed event.
     * @param \System\Delegate $handler The handler.
     * @param \Avalonia\Interactivity\RoutingStrategies $routes The routing strategies to listen to.
     * @param bool $handledEventsToo Whether handled events should also be listened for.
     * @return void
     */
    public function AddHandler($routedEvent, $handler, $routes = null, $handledEventsToo = null) {}

    /**
     * Removes a handler for the specified routed event.
     * @param \Avalonia\Interactivity\RoutedEvent $routedEvent The routed event.
     * @param \System\Delegate $handler The handler.
     * @return void
     */
    public function RemoveHandler($routedEvent, $handler) {}

    /**
     * Raises a routed event.
     * @param \Avalonia\Interactivity\RoutedEventArgs $e The event args.
     * @return void
     */
    public function RaiseEvent($e) {}

}
