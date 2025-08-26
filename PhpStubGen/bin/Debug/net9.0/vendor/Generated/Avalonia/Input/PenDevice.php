<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.PenDevice
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a pen/stylus device.
 */
class PenDevice implements \Avalonia\Input\IPenDevice, \System\IDisposable
{
    /**
     * @param \Avalonia\Input\Raw\RawInputEventArgs $e
     * @return void
     */
    public function ProcessRawEvent($e) {}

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
