<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IWindowingPlatform
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IWindowingPlatform
{
    /**
     * @return \Avalonia\Platform\IWindowImpl
     */
    public function CreateWindow();

    /**
     * @return \Avalonia\Platform\ITopLevelImpl
     */
    public function CreateEmbeddableTopLevel();

    /**
     * @return \Avalonia\Platform\IWindowImpl
     */
    public function CreateEmbeddableWindow();

    /**
     * @return \Avalonia\Platform\ITrayIconImpl
     */
    public function CreateTrayIcon();

}
