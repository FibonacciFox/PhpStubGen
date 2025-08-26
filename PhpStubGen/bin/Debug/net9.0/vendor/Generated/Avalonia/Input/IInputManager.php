<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.IInputManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Receives input from the windowing subsystem and dispatches it to interested parties for processing.
 */
interface IInputManager
{
    /**
     * Processes a raw input event.
     * @param \Avalonia\Input\Raw\RawInputEventArgs $e The raw input event.
     * @return void
     */
    public function ProcessInput($e);

}
