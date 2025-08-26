<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.KnownQuantizers
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains reusable static instances of known quantizing algorithms
 */
abstract class KnownQuantizers
{
    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Quantization\IQuantizer
     * Gets the adaptive Octree quantizer. Fast with good quality.
     */
    public static $Octree;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Quantization\IQuantizer
     * Gets the Xiaolin Wu's Color Quantizer which generates high quality output.
     */
    public static $Wu;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Quantization\IQuantizer
     * Gets the palette based quantizer consisting of web safe colors as defined in the CSS Color Module Level 4.
     */
    public static $WebSafe;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Quantization\IQuantizer
     * Gets the palette based quantizer consisting of colors as defined in the original second edition of Werner’s Nomenclature of Colours 1821. The hex codes were collected and defined by Nicholas Rougeux
     */
    public static $Werner;

}
