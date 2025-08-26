<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.PixelRowDelegateExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines extension methods that allow the application of user defined processing delegate to an .
 */
abstract class PixelRowDelegateExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext ProcessPixelRowsAsVector4(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\PixelRowOperation $rowOperation, \SixLabors\ImageSharp\PixelFormats\PixelConversionModifiers $modifiers)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext ProcessPixelRowsAsVector4(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\PixelRowOperation $rowOperation, \SixLabors\ImageSharp\Rectangle $rectangle)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext ProcessPixelRowsAsVector4(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\PixelRowOperation $rowOperation, \SixLabors\ImageSharp\Rectangle $rectangle, \SixLabors\ImageSharp\PixelFormats\PixelConversionModifiers $modifiers)
     */
    /**
     * Applies a user defined processing delegate to the image.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @param \SixLabors\ImageSharp\Processing\PixelRowOperation $rowOperation The user defined processing delegate to use to modify image rows.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function ProcessPixelRowsAsVector4($source, $rowOperation) {}

}
