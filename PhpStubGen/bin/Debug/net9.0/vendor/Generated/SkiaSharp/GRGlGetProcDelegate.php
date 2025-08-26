<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.GRGlGetProcDelegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The delegate that is used when locating the various endpoints of an OpenGL implementation.
 */
class GRGlGetProcDelegate extends \System\MulticastDelegate
{
    /**
     * @param \System\Object $context
     * @param string $name
     * @return \System\IntPtr
     */
    public function Invoke($context, $name) {}

    /**
     * @param \System\Object $context
     * @param string $name
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($context, $name, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return \System\IntPtr
     */
    public function EndInvoke($result) {}

}
