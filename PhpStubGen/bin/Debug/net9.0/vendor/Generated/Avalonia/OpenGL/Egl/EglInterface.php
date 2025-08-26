<?php
declare(strict_types=1);

namespace Avalonia\OpenGL\Egl;

/**
 * Stub generated from .NET type Avalonia.OpenGL.Egl.EglInterface
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class EglInterface
{
    /**
     * @var bool
     */
    public $IsGetPlatformDisplayExtAvailable;

    /**
     * @var bool
     */
    public $IsQueryDisplayAttribExtAvailable;

    /**
     * @var bool
     */
    public $IsQueryDeviceAttribExtAvailable;

    /**
     * @return int
     */
    public function GetError() {}

    /**
     * @param \System\IntPtr $nativeDisplay
     * @return \System\IntPtr
     */
    public function GetDisplay($nativeDisplay) {}

    /**
     * @param int $platform
     * @param \System\IntPtr $nativeDisplay
     * @param array $attrs
     * @return \System\IntPtr
     */
    public function GetPlatformDisplayExt($platform, $nativeDisplay, $attrs) {}

    /**
     * @param \System\IntPtr $display
     * @return void
     */
    public function Terminate($display) {}

    /**
     * @param \System\IntPtr $proc
     * @return \System\IntPtr
     */
    public function GetProcAddress($proc) {}

    /**
     * @param int $api
     * @return bool
     */
    public function BindApi($api) {}

    /**
     * @param \System\IntPtr $display
     * @param \System\IntPtr $config
     * @param \System\IntPtr $share
     * @param array $attrs
     * @return \System\IntPtr
     */
    public function CreateContext($display, $config, $share, $attrs) {}

    /**
     * @param \System\IntPtr $display
     * @param \System\IntPtr $context
     * @return bool
     */
    public function DestroyContext($display, $context) {}

    /**
     * @param \System\IntPtr $display
     * @param \System\IntPtr $config
     * @param array $attrs
     * @return \System\IntPtr
     */
    public function CreatePBufferSurface($display, $config, $attrs) {}

    /**
     * @param \System\IntPtr $display
     * @param \System\IntPtr $draw
     * @param \System\IntPtr $read
     * @param \System\IntPtr $context
     * @return bool
     */
    public function MakeCurrent($display, $draw, $read, $context) {}

    /**
     * @return \System\IntPtr
     */
    public function GetCurrentContext() {}

    /**
     * @return \System\IntPtr
     */
    public function GetCurrentDisplay() {}

    /**
     * @param int $readDraw
     * @return \System\IntPtr
     */
    public function GetCurrentSurface($readDraw) {}

    /**
     * @param \System\IntPtr $display
     * @param \System\IntPtr $surface
     * @return void
     */
    public function DestroySurface($display, $surface) {}

    /**
     * @param \System\IntPtr $display
     * @param \System\IntPtr $surface
     * @return void
     */
    public function SwapBuffers($display, $surface) {}

    /**
     * @param \System\IntPtr $display
     * @param \System\IntPtr $config
     * @param \System\IntPtr $window
     * @param array $attrs
     * @return \System\IntPtr
     */
    public function CreateWindowSurface($display, $config, $window, $attrs) {}

    /**
     * @param \System\IntPtr $display
     * @param \System\IntPtr $surface
     * @param int $buffer
     * @return int
     */
    public function BindTexImage($display, $surface, $buffer) {}

    /**
     * @return bool
     */
    public function WaitGL() {}

    /**
     * @return bool
     */
    public function WaitClient() {}

    /**
     * @param int $engine
     * @return bool
     */
    public function WaitNative($engine) {}

    /**
     * @param \System\IntPtr $display
     * @param int $i
     * @return \System\IntPtr
     */
    public function QueryStringNative($display, $i) {}

    /**
     * @param \System\IntPtr $display
     * @param int $i
     * @return string
     */
    public function QueryString($display, $i) {}

    /**
     * @param \System\IntPtr $display
     * @param int $buftype
     * @param \System\IntPtr $buffer
     * @param \System\IntPtr $config
     * @param array $attrib_list
     * @return \System\IntPtr
     */
    public function CreatePbufferFromClientBuffer($display, $buftype, $buffer, $config, $attrib_list) {}

}
