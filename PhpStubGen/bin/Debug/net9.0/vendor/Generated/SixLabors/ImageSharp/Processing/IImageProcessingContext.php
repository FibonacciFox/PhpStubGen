<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.IImageProcessingContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A pixel-agnostic interface to queue up image operations to apply to an image.
 */
interface IImageProcessingContext
{
    /**
     * @property \SixLabors\ImageSharp\Configuration $Configuration Gets the configuration which allows altering default behaviour or extending the library.
     */
    /**
     * Gets the image dimensions at the current point in the processing pipeline.
     * @return \SixLabors\ImageSharp\Size The .
     */
    public function GetCurrentSize();

    /**
     * Adds the processor to the current set of image operations to be applied.
     * @param \SixLabors\ImageSharp\Processing\Processors\IImageProcessor $processor The processor to apply.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The current operations class to allow chaining of operations.
     */
    public function ApplyProcessor($processor);

    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext ApplyProcessor(\SixLabors\ImageSharp\Processing\Processors\IImageProcessor $processor, \SixLabors\ImageSharp\Rectangle $rectangle)
     */
}
