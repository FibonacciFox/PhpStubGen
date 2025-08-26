<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.AvaloniaNativePlatformOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * OSX backend options.
 */
class AvaloniaNativePlatformOptions
{
    /**
     * @var bool
     * Embeds popups to the window when set to true. The default value is false.
     */
    public $OverlayPopups;

    /**
     * @var string
     * This property should be used in case you want to build Avalonia OSX native part by yourself and make your Avalonia app run with it. The default value is null.
     */
    public $AvaloniaNativeLibraryPath;

    /**
     * @var bool
     * If you distribute your app in App Store - it should be with sandbox enabled. This parameter enables  and related APIs, as well as wrapping all storage related calls in secure context. The default value is true.
     */
    public $AppSandboxEnabled;

}
