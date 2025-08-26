<?php
declare(strict_types=1);

namespace Avalonia\Media\Immutable;

/**
 * Stub generated from .NET type Avalonia.Media.Immutable.ImmutablePen
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes how a stroke is drawn.
 */
class ImmutablePen implements \Avalonia\Media\IPen
{
    /**
     * @var \Avalonia\Media\IBrush
     * Gets the brush used to draw the stroke.
     */
    public $Brush;

    /**
     * @var float
     * Gets the stroke thickness.
     */
    public $Thickness;

    /**
     * @var \Avalonia\Media\IDashStyle
     * Specifies the style of dashed lines drawn with a  object.
     */
    public $DashStyle;

    /**
     * @var \Avalonia\Media\PenLineCap
     * Specifies the type of graphic shape to use on both ends of a line.
     */
    public $LineCap;

    /**
     * @var \Avalonia\Media\PenLineJoin
     * Specifies how to join consecutive line or curve segments in a (subpaths) contained in a  object.
     */
    public $LineJoin;

    /**
     * @var float
     * The limit on the ratio of the miter length to half this pen's Thickness.
     */
    public $MiterLimit;

    /**
     * @method bool Equals(\Avalonia\Media\IPen $other)
     */
    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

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

}
