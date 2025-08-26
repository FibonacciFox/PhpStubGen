<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Advanced;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Advanced.AdvancedImageExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods over Image{TPixel}
 */
abstract class AdvancedImageExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Configuration GetConfiguration(\SixLabors\ImageSharp\ImageFrame $source)
     */
    /**
     * For a given file path find the best encoder to use via its extension.
     * @param \SixLabors\ImageSharp\Image $source The source image.
     * @param string $filePath The target file path to save the image to.
     * @return \SixLabors\ImageSharp\Formats\IImageEncoder The matching encoder.
     */
    public static function DetectEncoder($source, $filePath) {}

    /**
     * Accepts a  to implement a double-dispatch pattern in order to apply pixel-specific operations on non-generic  instances
     * @param \SixLabors\ImageSharp\Image $source The source image.
     * @param \SixLabors\ImageSharp\Advanced\IImageVisitor $visitor The image visitor.
     * @return void
     */
    public static function AcceptVisitor($source, $visitor) {}

    /**
     * Accepts a  to implement a double-dispatch pattern in order to apply pixel-specific operations on non-generic  instances
     * @param \SixLabors\ImageSharp\Image $source The source image.
     * @param \SixLabors\ImageSharp\Advanced\IImageVisitorAsync $visitor The image visitor.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests.
     * @return \System\Threading\Tasks\Task A   representing the asynchronous operation.
     */
    public static function AcceptVisitorAsync($source, $visitor, $cancellationToken = null) {}

    /**
     * Gets the configuration for the image.
     * @param \SixLabors\ImageSharp\Image $source The source image.
     * @return \SixLabors\ImageSharp\Configuration Returns the configuration.
     */
    public static function GetConfiguration($source) {}

}
