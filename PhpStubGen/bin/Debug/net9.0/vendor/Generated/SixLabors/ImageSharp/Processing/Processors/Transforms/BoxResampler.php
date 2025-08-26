<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Transforms;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Transforms.BoxResampler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The function implements the box algorithm. Similar to nearest neighbor when upscaling. When downscaling the pixels will average, merging together.
 */
class BoxResampler extends \System\ValueType implements \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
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
