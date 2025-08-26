<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.Win32PlatformOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Platform-specific options which apply to Windows.
 */
class Win32PlatformOptions
{
    /**
     * @var bool
     * Embeds popups to the window when set to true. The default value is false.
     */
    public $OverlayPopups;

    /**
     * @var bool
     * Render directly on the UI thread instead of using a dedicated render thread. Only applicable if  is set to . This setting is only recommended for interop with systems that must render on the UI thread, such as WPF. This setting is false by default.
     */
    public $ShouldRenderOnUIThread;

    /**
     * @var \Avalonia\Platform\IPlatformGraphics
     * Provides a way to use a custom-implemented graphics context such as a custom ISkiaGpu. When this property set  is ignored and  only accepts null or .
     */
    public $CustomPlatformGraphics;

    /**
     * @var \Avalonia\Win32DpiAwareness
     * Gets or sets the application's DPI awareness.
     */
    public $DpiAwareness;

}
