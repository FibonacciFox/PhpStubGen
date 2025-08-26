<?php
declare(strict_types=1);

namespace Avalonia\Rendering;

/**
 * Stub generated from .NET type Avalonia.Rendering.IRenderRoot
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the root of a renderable tree.
 */
interface IRenderRoot
{
    /**
     * @property \Avalonia\Size $ClientSize Gets the client size of the window.
     * @property \Avalonia\Rendering\IRenderer $Renderer Gets the renderer for the window.
     * @property \Avalonia\Rendering\IHitTester $HitTester
     * @property float $RenderScaling The scaling factor to use in rendering.
     */
    /**
     * Converts a point from screen to client coordinates.
     * @param \Avalonia\PixelPoint $point The point in screen device coordinates.
     * @return \Avalonia\Point The point in client coordinates.
     */
    public function PointToClient($point);

    /**
     * Converts a point from client to screen coordinates.
     * @param \Avalonia\Point $point The point in client coordinates.
     * @return \Avalonia\PixelPoint The point in screen device coordinates.
     */
    public function PointToScreen($point);

}
