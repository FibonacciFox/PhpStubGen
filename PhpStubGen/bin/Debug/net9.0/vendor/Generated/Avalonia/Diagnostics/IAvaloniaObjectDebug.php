<?php
declare(strict_types=1);

namespace Avalonia\Diagnostics;

/**
 * Stub generated from .NET type Avalonia.Diagnostics.IAvaloniaObjectDebug
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a debug interface into .
 */
interface IAvaloniaObjectDebug
{
    /**
     * Gets the subscriber list for the event.
     * @return array The subscribers or null if no subscribers.
     */
    public function GetPropertyChangedSubscribers();

}
