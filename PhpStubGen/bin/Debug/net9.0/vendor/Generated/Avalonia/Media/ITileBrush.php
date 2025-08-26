<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.ITileBrush
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A brush which displays a repeating image.
 */
interface ITileBrush extends \Avalonia\Media\IBrush
{
    /**
     * @property \Avalonia\Media\AlignmentX $AlignmentX Gets the horizontal alignment of a tile in the destination.
     * @property \Avalonia\Media\AlignmentY $AlignmentY Gets the horizontal alignment of a tile in the destination.
     * @property \Avalonia\RelativeRect $DestinationRect Gets the rectangle on the destination in which to paint a tile.
     * @property \Avalonia\RelativeRect $SourceRect Gets the rectangle of the source image that will be displayed.
     * @property \Avalonia\Media\Stretch $Stretch Gets a value indicating how the source rectangle will be stretched to fill the destination rect.
     * @property \Avalonia\Media\TileMode $TileMode Gets the brush's tile mode.
     */
}
