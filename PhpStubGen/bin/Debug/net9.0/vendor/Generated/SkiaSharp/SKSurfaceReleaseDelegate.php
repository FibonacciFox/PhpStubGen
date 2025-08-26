<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKSurfaceReleaseDelegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The delegate that is used when releasing the memory for a surface.
 */
class SKSurfaceReleaseDelegate extends \System\MulticastDelegate
{
    /**
     * @param \System\IntPtr $address
     * @param \System\Object $context
     * @return void
     */
    public function Invoke($address, $context) {}

    /**
     * @param \System\IntPtr $address
     * @param \System\Object $context
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($address, $context, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
