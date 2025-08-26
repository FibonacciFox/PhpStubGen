<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.TileBrush
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for brushes which display repeating images.
 */
abstract class TileBrush extends \Avalonia\Media\Brush implements \Avalonia\Media\ITileBrush
{
    /**
     * @var \Avalonia\Media\AlignmentX
     * Gets or sets the horizontal alignment of a tile in the destination.
     */
    public $AlignmentX;

    /**
     * @var \Avalonia\Media\AlignmentY
     * Gets or sets the horizontal alignment of a tile in the destination.
     */
    public $AlignmentY;

    /**
     * @var \Avalonia\RelativeRect
     * Gets or sets the rectangle on the destination in which to paint a tile.
     */
    public $DestinationRect;

    /**
     * @var \Avalonia\RelativeRect
     * Gets or sets the rectangle of the source image that will be displayed.
     */
    public $SourceRect;

    /**
     * @var \Avalonia\Media\Stretch
     * Gets or sets a value controlling how the source rectangle will be stretched to fill the destination rect.
     */
    public $Stretch;

    /**
     * @var \Avalonia\Media\TileMode
     * Gets or sets the brush's tile mode.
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
