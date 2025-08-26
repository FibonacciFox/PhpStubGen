<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.ShapeGraphicOptionsDefaultsExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Adds extensions that allow the processing of images to the  type.
 */
abstract class ShapeGraphicOptionsDefaultsExtensions
{
    /**
     * @method void SetShapeOptions(\SixLabors\ImageSharp\Configuration $configuration, \SixLabors\ImageSharp\Drawing\Processing\ShapeOptions $options)
     * @method \SixLabors\ImageSharp\Drawing\Processing\ShapeOptions GetShapeOptions(\SixLabors\ImageSharp\Configuration $configuration)
     */
    /**
     * Sets the default shape processing options against the image processing context.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $context The image processing context to store default against.
     * @param \SixLabors\ImageSharp\Drawing\Processing\ShapeOptions $options The default options to use.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The passed in  to allow chaining.
     */
    public static function SetShapeOptions($context, $options) {}

    /**
     * Gets the default shape processing options against the image processing context.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $context The image processing context to retrieve defaults from.
     * @return \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions The globaly configued default options.
     */
    public static function GetShapeGraphicsOptions($context) {}

    /**
     * Gets the default shape processing options against the image processing context.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $context The image processing context to retrieve defaults from.
     * @return \SixLabors\ImageSharp\Drawing\Processing\ShapeOptions The globaly configued default options.
     */
    public static function GetShapeOptions($context) {}

}
