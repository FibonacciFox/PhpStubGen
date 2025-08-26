<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\ColorSpaces\Companding;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.ColorSpaces.Companding.Rec709Companding
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implements the Rec. 709 companding function.
 */
abstract class Rec709Companding
{
    /**
     * Expands a companded channel to its linear equivalent with respect to the energy.
     * @param float $channel The channel value.
     * @return float The  representing the linear channel value.
     */
    public static function Expand($channel) {}

    /**
     * Compresses an uncompanded channel (linear) to its nonlinear equivalent.
     * @param float $channel The channel value.
     * @return float The  representing the nonlinear channel value.
     */
    public static function Compress($channel) {}

}
