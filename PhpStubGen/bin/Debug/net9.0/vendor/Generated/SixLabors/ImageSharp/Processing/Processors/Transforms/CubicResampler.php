<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Transforms;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Transforms.CubicResampler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Cubic filters contain a collection of different filters of varying B-Spline and Cardinal values. With these two values you can generate any smoothly fitting (continuious first derivative) piece-wise cubic filter.
 */
class CubicResampler extends \System\ValueType implements \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
{
    /**
     * @var float
     */
    public $Radius;

    /**
     * @param float $x
     * @return float
     */
    public function GetValue($x) {}

    /**
     * @return float
     */
    public function get_Radius() {}

}
