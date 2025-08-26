<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Transforms;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Transforms.NearestNeighborResampler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The function implements the nearest neighbor algorithm. This uses an unscaled filter which will select the closest pixel to the new pixels position.
 */
class NearestNeighborResampler extends \System\ValueType implements \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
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
