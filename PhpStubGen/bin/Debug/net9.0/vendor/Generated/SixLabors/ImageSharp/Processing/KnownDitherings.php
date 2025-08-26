<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.KnownDitherings
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains reusable static instances of known dithering algorithms.
 */
abstract class KnownDitherings
{
    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither
     * Gets the order ditherer using the 2x2 Bayer dithering matrix
     */
    public static $Bayer2x2;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither
     * Gets the order ditherer using the 3x3 dithering matrix
     */
    public static $Ordered3x3;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither
     * Gets the order ditherer using the 4x4 Bayer dithering matrix
     */
    public static $Bayer4x4;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither
     * Gets the order ditherer using the 8x8 Bayer dithering matrix
     */
    public static $Bayer8x8;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither
     * Gets the error Dither that implements the Atkinson algorithm.
     */
    public static $Atkinson;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither
     * Gets the error Dither that implements the Burks algorithm.
     */
    public static $Burks;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither
     * Gets the error Dither that implements the Floyd-Steinberg algorithm.
     */
    public static $FloydSteinberg;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither
     * Gets the error Dither that implements the Jarvis-Judice-Ninke algorithm.
     */
    public static $JarvisJudiceNinke;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither
     * Gets the error Dither that implements the Sierra-2 algorithm.
     */
    public static $Sierra2;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither
     * Gets the error Dither that implements the Sierra-3 algorithm.
     */
    public static $Sierra3;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither
     * Gets the error Dither that implements the Sierra-Lite algorithm.
     */
    public static $SierraLite;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither
     * Gets the error Dither that implements the Stevenson-Arce algorithm.
     */
    public static $StevensonArce;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither
     * Gets the error Dither that implements the Stucki algorithm.
     */
    public static $Stucki;

}
