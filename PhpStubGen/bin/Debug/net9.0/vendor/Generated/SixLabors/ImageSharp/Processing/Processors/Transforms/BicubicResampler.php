<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Transforms;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Transforms.BicubicResampler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The function implements the bicubic kernel algorithm W(x) as described on Wikipedia A commonly used algorithm within image processing that preserves sharpness better than triangle interpolation.
 */
class BicubicResampler extends \System\ValueType implements \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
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
