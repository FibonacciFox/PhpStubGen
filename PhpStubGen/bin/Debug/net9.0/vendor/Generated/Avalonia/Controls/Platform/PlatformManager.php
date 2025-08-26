<?php
declare(strict_types=1);

namespace Avalonia\Controls\Platform;

/**
 * Stub generated from .NET type Avalonia.Controls.Platform.PlatformManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PlatformManager
{
    /**
     * @return \System\IDisposable
     */
    public static function DesignerMode() {}

    /**
     * @param float $factor
     * @return void
     */
    public static function SetDesignerScalingFactor($factor) {}

    /**
     * @return \Avalonia\Platform\ITrayIconImpl
     */
    public static function CreateTrayIcon() {}

    /**
     * @return \Avalonia\Platform\IWindowImpl
     */
    public static function CreateWindow() {}

    /**
     * @return \Avalonia\Platform\IWindowImpl
     */
    public static function CreateEmbeddableWindow() {}

    /**
     * @return \Avalonia\Platform\ITopLevelImpl
     */
    public static function CreateEmbeddableTopLevel() {}

}
