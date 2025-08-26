<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.TouchDevice
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Handles raw touch events
 */
class TouchDevice implements \Avalonia\Input\IPointerDevice, \System\IDisposable
{
    /**
     * @param \Avalonia\Input\Raw\RawInputEventArgs $ev
     * @return void
     */
    public function ProcessRawEvent($ev) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \Avalonia\Input\Raw\RawPointerEventArgs $ev
     * @return \Avalonia\Input\IPointer
     */
    public function TryGetPointer($ev) {}

}
