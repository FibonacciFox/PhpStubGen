<?php
declare(strict_types=1);

namespace Avalonia\Media\Immutable;

/**
 * Stub generated from .NET type Avalonia.Media.Immutable.ImmutableTileBrush
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A brush which displays a repeating image.
 */
abstract class ImmutableTileBrush implements \Avalonia\Media\ITileBrush, \Avalonia\Media\IImmutableBrush
{
    /**
     * @var \Avalonia\Media\AlignmentX
     */
    public $AlignmentX;

    /**
     * @var \Avalonia\Media\AlignmentY
     */
    public $AlignmentY;

    /**
     * @var \Avalonia\RelativeRect
     */
    public $DestinationRect;

    /**
     * @var float
     */
    public $Opacity;

    /**
     * @var \Avalonia\Media\ITransform
     * Gets the transform of the brush.
     */
    public $Transform;

    /**
     * @var \Avalonia\RelativePoint
     * Gets the transform origin of the brush
     */
    public $TransformOrigin;

    /**
     * @var \Avalonia\RelativeRect
     */
    public $SourceRect;

    /**
     * @var \Avalonia\Media\Stretch
     */
    public $Stretch;

    /**
     * @var \Avalonia\Media\TileMode
     */
    public $TileMode;

    /**
     * @return \Avalonia\Media\AlignmentX
     */
    public function get_AlignmentX() {}

    /**
     * @return \Avalonia\Media\AlignmentY
     */
    public function get_AlignmentY() {}

    /**
     * @return \Avalonia\RelativeRect
     */
    public function get_DestinationRect() {}

    /**
     * @return \Avalonia\RelativeRect
     */
    public function get_SourceRect() {}

    /**
     * @return \Avalonia\Media\Stretch
     */
    public function get_Stretch() {}

    /**
     * @return \Avalonia\Media\TileMode
     */
    public function get_TileMode() {}

}
