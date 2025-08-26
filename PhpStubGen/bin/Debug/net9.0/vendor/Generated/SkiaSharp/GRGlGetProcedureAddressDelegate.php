<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.GRGlGetProcedureAddressDelegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * To be added.
 */
class GRGlGetProcedureAddressDelegate extends \System\MulticastDelegate
{
    /**
     * @param string $name
     * @return \System\IntPtr
     */
    public function Invoke($name) {}

    /**
     * @param string $name
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($name, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return \System\IntPtr
     */
    public function EndInvoke($result) {}

}
