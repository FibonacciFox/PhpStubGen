<?php
declare(strict_types=1);

namespace Avalonia\Rendering;

/**
 * Stub generated from .NET type Avalonia.Rendering.IRenderer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the interface for a renderer.
 */
interface IRenderer extends \System\IDisposable
{
    /**
     * @property \Avalonia\Rendering\RendererDiagnostics $Diagnostics Gets a value indicating whether the renderer should draw specific diagnostics.
     * @property \Pchp\Core\ClrEvent $SceneInvalidated Raised when a portion of the scene has been invalidated.
     */
    /**
     * Mark a visual as dirty and needing re-rendering.
     * @param \Avalonia\Visual $visual The visual.
     * @return void
     */
    public function AddDirty($visual);

    /**
     * Informs the renderer that the z-ordering of a visual's children has changed.
     * @param \Avalonia\Visual $visual The visual.
     * @return void
     */
    public function RecalculateChildren($visual);

    /**
     * Called when a resize notification is received by the control being rendered.
     * @param \Avalonia\Size $size The new size of the window.
     * @return void
     */
    public function Resized($size);

    /**
     * Called when a paint notification is received by the control being rendered.
     * @param \Avalonia\Rect $rect The dirty rectangle.
     * @return void
     */
    public function Paint($rect);

    /**
     * Starts the renderer.
     * @return void
     */
    public function Start();

    /**
     * Stops the renderer.
     * @return void
     */
    public function Stop();

}
