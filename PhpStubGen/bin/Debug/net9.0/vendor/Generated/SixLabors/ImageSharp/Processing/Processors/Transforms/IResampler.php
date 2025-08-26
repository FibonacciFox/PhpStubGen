<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Transforms;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Transforms.IResampler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates an interpolation algorithm for resampling images.
 */
interface IResampler
{
    /**
     * @property float $Radius Gets the radius in which to sample pixels.
     */
    /**
     * Gets the result of the interpolation algorithm.
     * @param float $x The value to process.
     * @return float The
     */
    public function GetValue($x);

}
