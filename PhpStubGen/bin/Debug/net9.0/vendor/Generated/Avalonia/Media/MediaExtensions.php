<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.MediaExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides extension methods for Avalonia media.
 */
abstract class MediaExtensions
{
    /**
     * Calculates scaling based on a  value.
     * @param \Avalonia\Media\Stretch $stretch The stretch mode.
     * @param \Avalonia\Size $destinationSize The size of the destination viewport.
     * @param \Avalonia\Size $sourceSize The size of the source.
     * @param \Avalonia\Media\StretchDirection $stretchDirection The stretch direction.
     * @return \Avalonia\Vector A vector with the X and Y scaling factors.
     */
    public static function CalculateScaling($stretch, $destinationSize, $sourceSize, $stretchDirection = null) {}

    /**
     * Calculates a scaled size based on a  value.
     * @param \Avalonia\Media\Stretch $stretch The stretch mode.
     * @param \Avalonia\Size $destinationSize The size of the destination viewport.
     * @param \Avalonia\Size $sourceSize The size of the source.
     * @param \Avalonia\Media\StretchDirection $stretchDirection The stretch direction.
     * @return \Avalonia\Size The size of the stretched source.
     */
    public static function CalculateSize($stretch, $destinationSize, $sourceSize, $stretchDirection = null) {}

}
