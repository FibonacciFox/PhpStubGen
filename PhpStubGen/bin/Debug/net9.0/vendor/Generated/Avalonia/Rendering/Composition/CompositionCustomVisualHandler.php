<?php
declare(strict_types=1);

namespace Avalonia\Rendering\Composition;

/**
 * Stub generated from .NET type Avalonia.Rendering.Composition.CompositionCustomVisualHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class CompositionCustomVisualHandler
{
    /**
     * @param \System\Object $message
     * @return void
     */
    public function OnMessage($message) {}

    /**
     * @return void
     */
    public function OnAnimationFrameUpdate() {}

    /**
     * @param \Avalonia\Media\ImmediateDrawingContext $drawingContext
     * @return void
     */
    public function OnRender($drawingContext) {}

    /**
     * @return \Avalonia\Rect
     */
    public function GetRenderBounds() {}

}
