<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.GraphicOptionsDefaultsExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Adds extensions that allow the processing of images to the  type.
 */
abstract class GraphicOptionsDefaultsExtensions
{
    /**
     * @method void SetGraphicsOptions(\SixLabors\ImageSharp\Configuration $configuration, \SixLabors\ImageSharp\GraphicsOptions $options)
     * @method \SixLabors\ImageSharp\GraphicsOptions GetGraphicsOptions(\SixLabors\ImageSharp\Configuration $configuration)
     */
    /**
     * Sets the default options against the image processing context.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $context The image processing context to store default against.
     * @param \SixLabors\ImageSharp\GraphicsOptions $options The default options to use.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The passed in  to allow chaining.
     */
    public static function SetGraphicsOptions($context, $options) {}

    /**
     * Gets the default options against the image processing context.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $context The image processing context to retrieve defaults from.
     * @return \SixLabors\ImageSharp\GraphicsOptions The globaly configued default options.
     */
    public static function GetGraphicsOptions($context) {}

}
