<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.KnownResamplers
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains reusable static instances of known resampling algorithms
 */
abstract class KnownResamplers
{
    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets the Bicubic sampler that implements the bicubic kernel algorithm W(x)
     */
    public static $Bicubic;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets the Box sampler that implements the box algorithm. Similar to nearest neighbor when upscaling. When downscaling the pixels will average, merging pixels together.
     */
    public static $Box;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets the Catmull-Rom sampler, a well known standard Cubic Filter often used as a interpolation function
     */
    public static $CatmullRom;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets the Hermite sampler. A type of smoothed triangular interpolation filter that rounds off strong edges while preserving flat 'color levels' in the original image.
     */
    public static $Hermite;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets the Lanczos kernel sampler that implements smooth interpolation with a radius of 2 pixels. This algorithm provides sharpened results when compared to others when downsampling.
     */
    public static $Lanczos2;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets the Lanczos kernel sampler that implements smooth interpolation with a radius of 3 pixels This algorithm provides sharpened results when compared to others when downsampling.
     */
    public static $Lanczos3;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets the Lanczos kernel sampler that implements smooth interpolation with a radius of 5 pixels This algorithm provides sharpened results when compared to others when downsampling.
     */
    public static $Lanczos5;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets the Lanczos kernel sampler that implements smooth interpolation with a radius of 8 pixels This algorithm provides sharpened results when compared to others when downsampling.
     */
    public static $Lanczos8;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets the Mitchell-Netravali sampler. This seperable cubic algorithm yields a very good equilibrium between detail preservation (sharpness) and smoothness.
     */
    public static $MitchellNetravali;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets the Nearest-Neighbour sampler that implements the nearest neighbor algorithm. This uses a very fast, unscaled filter which will select the closest pixel to the new pixels position.
     */
    public static $NearestNeighbor;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets the Robidoux sampler. This algorithm developed by Nicolas Robidoux providing a very good equilibrium between detail preservation (sharpness) and smoothness comparable to .
     */
    public static $Robidoux;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets the Robidoux Sharp sampler. A sharpened form of the  sampler
     */
    public static $RobidouxSharp;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets the Spline sampler. A separable cubic algorithm similar to  but yielding smoother results.
     */
    public static $Spline;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets the Triangle sampler, otherwise known as Bilinear. This interpolation algorithm can be used where perfect image transformation with pixel matching is impossible, so that one can calculate and assign appropriate intensity values to pixels
     */
    public static $Triangle;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets the Welch sampler. A high speed algorithm that delivers very sharpened results.
     */
    public static $Welch;

}
