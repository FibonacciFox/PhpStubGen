<?php
declare(strict_types=1);

namespace Avalonia\Media\Immutable;

/**
 * Stub generated from .NET type Avalonia.Media.Immutable.ImmutableTextDecoration
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An immutable representation of a .
 */
class ImmutableTextDecoration
{
    /**
     * @var \Avalonia\Media\TextDecorationLocation
     * Gets or sets the location.
     */
    public $Location;

    /**
     * @var \Avalonia\Media\Immutable\ImmutablePen
     * Gets or sets the pen.
     */
    public $Pen;

    /**
     * @var \Avalonia\Media\TextDecorationUnit
     * Gets the units in which the Thickness of the text decoration's  is expressed.
     */
    public $PenThicknessUnit;

    /**
     * @var float
     * Gets or sets the pen offset.
     */
    public $PenOffset;

    /**
     * @var \Avalonia\Media\TextDecorationUnit
     * Gets the units in which the  value is expressed.
     */
    public $PenOffsetUnit;

}
