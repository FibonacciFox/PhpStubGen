<?php
declare(strict_types=1);

namespace Avalonia\Controls\Shapes;

/**
 * Stub generated from .NET type Avalonia.Controls.Shapes.Shape
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a base class for shape elements, such as ,  and .
 */
abstract class Shape extends \Avalonia\Controls\Control
{
    /**
     * @var \Avalonia\Media\Geometry
     * Gets a value that represents the  of the shape.
     */
    public $DefiningGeometry;

    /**
     * @var \Avalonia\Media\Geometry
     * Gets a value that represents the final rendered  of the shape.
     */
    public $RenderedGeometry;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets the  that specifies how the shape's interior is painted.
     */
    public $Fill;

    /**
     * @var \Avalonia\Media\Stretch
     * Gets or sets a  enumeration value that describes how the shape fills its allocated space.
     */
    public $Stretch;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets the  that specifies how the shape's outline is painted.
     */
    public $Stroke;

    /**
     * @var float
     * Gets or sets a value that specifies the distance within the dash pattern where a dash begins.
     */
    public $StrokeDashOffset;

    /**
     * @var float
     * Gets or sets the width of the shape outline.
     */
    public $StrokeThickness;

    /**
     * @var \Avalonia\Media\PenLineCap
     * Gets or sets a  enumeration value that describes the shape at the ends of a line.
     */
    public $StrokeLineCap;

    /**
     * @var \Avalonia\Media\PenLineJoin
     * Gets or sets a  enumeration value that specifies the type of join that is used at the vertices of a Shape.
     */
    public $StrokeJoin;

    /**
     * @param \Avalonia\Media\DrawingContext $context
     * @return void
     */
    public function Render($context) {}

}
