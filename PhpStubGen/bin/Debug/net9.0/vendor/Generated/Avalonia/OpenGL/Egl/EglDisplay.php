<?php
declare(strict_types=1);

namespace Avalonia\OpenGL\Egl;

/**
 * Stub generated from .NET type Avalonia.OpenGL.Egl.EglDisplay
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class EglDisplay implements \System\IDisposable
{
    /**
     * @var bool
     */
    public $SupportsSharing;

    /**
     * @var \System\IntPtr
     */
    public $Handle;

    /**
     * @var \System\IntPtr
     */
    public $Config;

    /**
     * @var \Avalonia\OpenGL\Egl\EglInterface
     */
    public $EglInterface;

    /**
     * @var bool
     */
    public $IsLost;

    /**
     * @param \Avalonia\OpenGL\Egl\EglContextOptions $options
     * @return \Avalonia\OpenGL\Egl\EglContext
     */
    public function CreateContext($options) {}

    /**
     * @param \System\IntPtr $window
     * @return \Avalonia\OpenGL\Egl\EglSurface
     */
    public function CreateWindowSurface($window) {}

    /**
     * @param int $bufferType
     * @param \System\IntPtr $handle
     * @param array $attribs
     * @return \Avalonia\OpenGL\Egl\EglSurface
     */
    public function CreatePBufferFromClientBuffer($bufferType, $handle, $attribs) {}

    /**
     * @return \System\IDisposable
     */
    public function Lock() {}

    /**
     * @return void
     */
    public function Dispose() {}

}
