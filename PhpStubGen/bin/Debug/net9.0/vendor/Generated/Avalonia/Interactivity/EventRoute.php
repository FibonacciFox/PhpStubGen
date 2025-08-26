<?php
declare(strict_types=1);

namespace Avalonia\Interactivity;

/**
 * Stub generated from .NET type Avalonia.Interactivity.EventRoute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Holds the route for a routed event and supports raising an event on that route.
 */
class EventRoute implements \System\IDisposable
{
    /**
     * @var bool
     * Gets a value indicating whether the route has any handlers.
     */
    public $HasHandlers;

    /**
     * Adds a class handler to the route.
     * @param \Avalonia\Interactivity\Interactive $target The target on which the event should be raised.
     * @return void
     */
    public function AddClassHandler($target) {}

    /**
     * Raises an event along the route.
     * @param \Avalonia\Interactivity\Interactive $source The event source.
     * @param \Avalonia\Interactivity\RoutedEventArgs $e The event args.
     * @return void
     */
    public function RaiseEvent($source, $e) {}

    /**
     * Disposes of the event route.
     * @return void
     */
    public function Dispose() {}

}
