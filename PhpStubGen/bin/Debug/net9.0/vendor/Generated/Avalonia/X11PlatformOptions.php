<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.X11PlatformOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Platform-specific options which apply to Linux.
 */
class X11PlatformOptions
{
    /**
     * @var bool
     * Embeds popups to the window when set to true. The default value is false.
     */
    public $OverlayPopups;

    /**
     * @var bool
     * Enables global menu support on Linux desktop environments where it's supported (e. g. XFCE and MATE with plugin, KDE, etc). The default value is true.
     */
    public $UseDBusMenu;

    /**
     * @var bool
     * Enables DBus file picker instead of GTK. The default value is true.
     */
    public $UseDBusFilePicker;

    /**
     * @var bool
     * Determines whether to use Input Focus Proxy. The default value is false.
     */
    public $EnableInputFocusProxy;

    /**
     * @var bool
     * Determines whether to enable support for the X Session Management Protocol.
     */
    public $EnableSessionManagement;

    /**
     * @var bool
     * Render directly on the UI thread instead of using a dedicated render thread. This can be usable if your device don't have multiple cores to begin with. This setting is false by default.
     */
    public $ShouldRenderOnUIThread;

    /**
     * @var string
     */
    public $WmClass;

    /**
     * @var bool
     * If this option is set to true, GMainLoop and GSource based dispatcher implementation will be used instead of epoll-based one. Use this if you need to use GLib-based libraries on the main thread
     */
    public $UseGLibMainLoop;

}
