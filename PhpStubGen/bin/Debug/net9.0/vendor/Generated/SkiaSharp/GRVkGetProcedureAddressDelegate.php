<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.GRVkGetProcedureAddressDelegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * To be added.
 */
class GRVkGetProcedureAddressDelegate extends \System\MulticastDelegate
{
    /**
     * @param string $name
     * @param \System\IntPtr $instance
     * @param \System\IntPtr $device
     * @return \System\IntPtr
     */
    public function Invoke($name, $instance, $device) {}

    /**
     * @param string $name
     * @param \System\IntPtr $instance
     * @param \System\IntPtr $device
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($name, $instance, $device, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return \System\IntPtr
     */
    public function EndInvoke($result) {}

}
