<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.IInputDevice
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IInputDevice
{
    /**
     * Processes raw event. Is called after preprocessing by InputManager
     * @param \Avalonia\Input\Raw\RawInputEventArgs $ev
     * @return void
     */
    public function ProcessRawEvent($ev);

}
