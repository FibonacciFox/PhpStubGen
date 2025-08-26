<?php
declare(strict_types=1);

namespace Avalonia\Rendering\SceneGraph;

/**
 * Stub generated from .NET type Avalonia.Rendering.SceneGraph.ICustomDrawOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ICustomDrawOperation extends \System\IDisposable
{
    /**
     * @property \Avalonia\Rect $Bounds Gets the bounds of the visible content in the node in global coordinates.
     */
    /**
     * Hit test the geometry in this node.
     * @param \Avalonia\Point $p The point in global coordinates.
     * @return bool True if the point hits the node's geometry; otherwise false.
     */
    public function HitTest($p);

    /**
     * Renders the node to a drawing context.
     * @param \Avalonia\Media\ImmediateDrawingContext $context The drawing context.
     * @return void
     */
    public function Render($context);

}
