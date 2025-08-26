<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.TextDecoration
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a text decoration, which is a visual ornamentation that is added to text (such as an underline).
 */
class TextDecoration extends \Avalonia\AvaloniaObject
{
    /**
     * @var \Avalonia\Media\TextDecorationLocation
     * Gets or sets the location.
     */
    public $Location;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets the  that specifies how the  is painted.
     */
    public $Stroke;

    /**
     * @var \Avalonia\Media\TextDecorationUnit
     * Gets the units in which the thickness of the  is expressed.
     */
    public $StrokeThicknessUnit;

    /**
     * @var float
     * Gets or sets a value that specifies the distance within the dash pattern where a dash begins.
     */
    public $StrokeDashOffset;

    /**
     * @var float
     * Gets or sets the thickness of the .
     */
    public $StrokeThickness;

    /**
     * @var \Avalonia\Media\PenLineCap
     * Gets or sets a  enumeration value that describes the shape at the ends of a line.
     */
    public $StrokeLineCap;

    /**
     * @var float
     * The stroke's offset.
     */
    public $StrokeOffset;

    /**
     * @var \Avalonia\Media\TextDecorationUnit
     * Gets the units in which the  value is expressed.
     */
    public $StrokeOffsetUnit;

}
