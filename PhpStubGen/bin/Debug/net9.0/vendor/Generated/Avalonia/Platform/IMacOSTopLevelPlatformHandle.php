<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IMacOSTopLevelPlatformHandle
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IMacOSTopLevelPlatformHandle
{
    /**
     * @property \System\IntPtr $NSView
     * @property \System\IntPtr $NSWindow
     */
    /**
     * @return \System\IntPtr
     */
    public function GetNSViewRetained();

    /**
     * @return \System\IntPtr
     */
    public function GetNSWindowRetained();

}
