<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Transforms;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Transforms.TriangleResampler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The function implements the triangle (bilinear) algorithm. Bilinear interpolation can be used where perfect image transformation with pixel matching is impossible, so that one can calculate and assign appropriate intensity values to pixels.
 */
class TriangleResampler extends \System\ValueType implements \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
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
