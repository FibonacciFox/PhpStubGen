<?php
declare(strict_types=1);

namespace Avalonia\Rendering;

/**
 * Stub generated from .NET type Avalonia.Rendering.SceneInvalidatedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides data for the  event.
 */
class SceneInvalidatedEventArgs extends \System\EventArgs
{
    /**
     * @var \Avalonia\Rect
     * Gets the invalidated area.
     */
    public $DirtyRect;

    /**
     * @var \Avalonia\Rendering\IRenderRoot
     * Gets the render root that has been invalidated.
     */
    public $RenderRoot;

}
