<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.KnownEdgeDetectorKernels
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains reusable static instances of known edge detection kernels.
 */
abstract class KnownEdgeDetectorKernels
{
    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetector2DKernel
     * Gets the Kayyali edge detector kernel.
     */
    public static $Kayyali;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetectorCompassKernel
     * Gets the Kirsch edge detector kernel.
     */
    public static $Kirsch;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetectorKernel
     * Gets the Laplacian 3x3 edge detector kernel.
     */
    public static $Laplacian3x3;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetectorKernel
     * Gets the Laplacian 5x5 edge detector kernel.
     */
    public static $Laplacian5x5;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetectorKernel
     * Gets the Laplacian of Gaussian edge detector kernel.
     */
    public static $LaplacianOfGaussian;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetector2DKernel
     * Gets the Prewitt edge detector kernel.
     */
    public static $Prewitt;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetector2DKernel
     * Gets the Roberts-Cross edge detector kernel.
     */
    public static $RobertsCross;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetectorCompassKernel
     * Gets the Robinson edge detector kernel.
     */
    public static $Robinson;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetector2DKernel
     * Gets the Scharr edge detector kernel.
     */
    public static $Scharr;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetector2DKernel
     * Gets the Sobel edge detector kernel.
     */
    public static $Sobel;

}
