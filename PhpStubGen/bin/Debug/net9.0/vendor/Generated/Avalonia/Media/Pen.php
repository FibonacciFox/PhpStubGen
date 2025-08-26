<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.Pen
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes how a stroke is drawn.
 */
class Pen extends \Avalonia\AvaloniaObject implements \Avalonia\Media\IPen, \Avalonia\Rendering\Composition\ICompositorSerializable
{
    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets the brush used to draw the stroke.
     */
    public $Brush;

    /**
     * @var float
     * Gets or sets the stroke thickness.
     */
    public $Thickness;

    /**
     * @var \Avalonia\Media\IDashStyle
     * Gets or sets the style of dashed lines drawn with a  object.
     */
    public $DashStyle;

    /**
     * @var \Avalonia\Media\PenLineCap
     * Gets or sets the type of shape to use on both ends of a line.
     */
    public $LineCap;

    /**
     * @var \Avalonia\Media\PenLineJoin
     * Gets or sets the join style for the ends of two consecutive lines drawn with this .
     */
    public $LineJoin;

    /**
     * @var float
     * Gets or sets the limit of the thickness of the join on a mitered corner.
     */
    public $MiterLimit;

    /**
     * Creates an immutable clone of the brush.
     * @return \Avalonia\Media\Immutable\ImmutablePen The immutable clone.
     */
    public function ToImmutable() {}

    /**
     * @return \Avalonia\Media\IBrush
     */
    public function get_Brush() {}

    /**
     * @return \Avalonia\Media\IDashStyle
     */
    public function get_DashStyle() {}

    /**
     * @return \Avalonia\Media\PenLineCap
     */
    public function get_LineCap() {}

    /**
     * @return \Avalonia\Media\PenLineJoin
     */
    public function get_LineJoin() {}

    /**
     * @return float
     */
    public function get_MiterLimit() {}

    /**
     * @return float
     */
    public function get_Thickness() {}

    /**
     * @param \Avalonia\Rendering\Composition\Compositor $c
     * @return \Avalonia\Rendering\Composition\Server\SimpleServerObject
     */
    public function TryGetServer($c) {}

    /**
     * @param \Avalonia\Rendering\Composition\Compositor $c
     * @param \Avalonia\Rendering\Composition\Transport\BatchStreamWriter $writer
     * @return void
     */
    public function SerializeChanges($c, $writer) {}

}
