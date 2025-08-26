<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.MacOSPlatformOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * OSX front-end options.
 */
class MacOSPlatformOptions
{
    /**
     * @var bool
     * Determines whether to show your application in the dock when it runs. The default value is true.
     */
    public $ShowInDock;

    /**
     * @var bool
     * By default, Avalonia adds items like Quit, Hide to the OSX Application Menu. You can prevent Avalonia from adding those items to the OSX Application Menu with this property. The default value is false.
     */
    public $DisableDefaultApplicationMenuItems;

    /**
     * @var bool
     * Gets or sets a value indicating whether the native macOS menu bar will be enabled for the application.
     */
    public $DisableNativeMenus;

    /**
     * @var bool
     * Gets or sets a value indicating whether the native macOS should set [NSProcessInfo setProcessName] in runtime.
     */
    public $DisableSetProcessName;

    /**
     * @var bool
     * Gets or sets a value indicating whether Avalonia can install its own AppDelegate. Disabling this can be useful in some scenarios like when running as a plugin inside an existing macOS application.
     */
    public $DisableAvaloniaAppDelegate;

}
