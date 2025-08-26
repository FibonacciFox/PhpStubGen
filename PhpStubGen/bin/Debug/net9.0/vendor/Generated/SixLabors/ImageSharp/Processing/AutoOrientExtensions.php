<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.AutoOrientExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines extensions that allow the application of auto-orientation operations to an using Mutate/Clone.
 */
abstract class AutoOrientExtensions
{
    /**
     * Adjusts an image so that its orientation is suitable for viewing. Adjustments are based on EXIF metadata embedded in the image.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image to auto rotate.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function AutoOrient($source) {}

}
