<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.ImageExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods for the  type.
 */
abstract class ImageExtensions
{
    /**
     * @method void SaveAsBmp(\SixLabors\ImageSharp\Image $source, string $path, \SixLabors\ImageSharp\Formats\Bmp\BmpEncoder $encoder)
     * @method void SaveAsBmp(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream)
     * @method void SaveAsBmp(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream, \SixLabors\ImageSharp\Formats\Bmp\BmpEncoder $encoder)
     * @method \System\Threading\Tasks\Task SaveAsBmpAsync(\SixLabors\ImageSharp\Image $source, string $path, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SaveAsBmpAsync(\SixLabors\ImageSharp\Image $source, string $path, \SixLabors\ImageSharp\Formats\Bmp\BmpEncoder $encoder, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SaveAsBmpAsync(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SaveAsBmpAsync(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream, \SixLabors\ImageSharp\Formats\Bmp\BmpEncoder $encoder, \System\Threading\CancellationToken $cancellationToken)
     * @method void SaveAsGif(\SixLabors\ImageSharp\Image $source, string $path, \SixLabors\ImageSharp\Formats\Gif\GifEncoder $encoder)
     * @method void SaveAsGif(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream)
     * @method void SaveAsGif(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream, \SixLabors\ImageSharp\Formats\Gif\GifEncoder $encoder)
     * @method \System\Threading\Tasks\Task SaveAsGifAsync(\SixLabors\ImageSharp\Image $source, string $path, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SaveAsGifAsync(\SixLabors\ImageSharp\Image $source, string $path, \SixLabors\ImageSharp\Formats\Gif\GifEncoder $encoder, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SaveAsGifAsync(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SaveAsGifAsync(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream, \SixLabors\ImageSharp\Formats\Gif\GifEncoder $encoder, \System\Threading\CancellationToken $cancellationToken)
     * @method void SaveAsJpeg(\SixLabors\ImageSharp\Image $source, string $path, \SixLabors\ImageSharp\Formats\Jpeg\JpegEncoder $encoder)
     * @method void SaveAsJpeg(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream)
     * @method void SaveAsJpeg(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream, \SixLabors\ImageSharp\Formats\Jpeg\JpegEncoder $encoder)
     * @method \System\Threading\Tasks\Task SaveAsJpegAsync(\SixLabors\ImageSharp\Image $source, string $path, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SaveAsJpegAsync(\SixLabors\ImageSharp\Image $source, string $path, \SixLabors\ImageSharp\Formats\Jpeg\JpegEncoder $encoder, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SaveAsJpegAsync(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SaveAsJpegAsync(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream, \SixLabors\ImageSharp\Formats\Jpeg\JpegEncoder $encoder, \System\Threading\CancellationToken $cancellationToken)
     * @method void SaveAsPng(\SixLabors\ImageSharp\Image $source, string $path, \SixLabors\ImageSharp\Formats\Png\PngEncoder $encoder)
     * @method void SaveAsPng(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream)
     * @method void SaveAsPng(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream, \SixLabors\ImageSharp\Formats\Png\PngEncoder $encoder)
     * @method \System\Threading\Tasks\Task SaveAsPngAsync(\SixLabors\ImageSharp\Image $source, string $path, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SaveAsPngAsync(\SixLabors\ImageSharp\Image $source, string $path, \SixLabors\ImageSharp\Formats\Png\PngEncoder $encoder, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SaveAsPngAsync(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SaveAsPngAsync(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream, \SixLabors\ImageSharp\Formats\Png\PngEncoder $encoder, \System\Threading\CancellationToken $cancellationToken)
     * @method void SaveAsTga(\SixLabors\ImageSharp\Image $source, string $path, \SixLabors\ImageSharp\Formats\Tga\TgaEncoder $encoder)
     * @method void SaveAsTga(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream)
     * @method void SaveAsTga(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream, \SixLabors\ImageSharp\Formats\Tga\TgaEncoder $encoder)
     * @method \System\Threading\Tasks\Task SaveAsTgaAsync(\SixLabors\ImageSharp\Image $source, string $path, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SaveAsTgaAsync(\SixLabors\ImageSharp\Image $source, string $path, \SixLabors\ImageSharp\Formats\Tga\TgaEncoder $encoder, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SaveAsTgaAsync(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SaveAsTgaAsync(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream, \SixLabors\ImageSharp\Formats\Tga\TgaEncoder $encoder, \System\Threading\CancellationToken $cancellationToken)
     * @method void Save(\SixLabors\ImageSharp\Image $source, string $path, \SixLabors\ImageSharp\Formats\IImageEncoder $encoder)
     * @method void Save(\SixLabors\ImageSharp\Image $source, \System\IO\Stream $stream, \SixLabors\ImageSharp\Formats\IImageFormat $format)
     * @method \System\Threading\Tasks\Task SaveAsync(\SixLabors\ImageSharp\Image $source, string $path, \SixLabors\ImageSharp\Formats\IImageEncoder $encoder, \System\Threading\CancellationToken $cancellationToken)
     */
    /**
     * Saves the image to the given stream with the Bmp format.
     * @param \SixLabors\ImageSharp\Image $source The image this method extends.
     * @param string $path The file path to save the image to.
     * @return void
     */
    public static function SaveAsBmp($source, $path) {}

    /**
     * Saves the image to the given stream with the Bmp format.
     * @param \SixLabors\ImageSharp\Image $source The image this method extends.
     * @param string $path The file path to save the image to.
     * @return \System\Threading\Tasks\Task A  representing the asynchronous operation.
     */
    public static function SaveAsBmpAsync($source, $path) {}

    /**
     * Saves the image to the given stream with the Gif format.
     * @param \SixLabors\ImageSharp\Image $source The image this method extends.
     * @param string $path The file path to save the image to.
     * @return void
     */
    public static function SaveAsGif($source, $path) {}

    /**
     * Saves the image to the given stream with the Gif format.
     * @param \SixLabors\ImageSharp\Image $source The image this method extends.
     * @param string $path The file path to save the image to.
     * @return \System\Threading\Tasks\Task A  representing the asynchronous operation.
     */
    public static function SaveAsGifAsync($source, $path) {}

    /**
     * Saves the image to the given stream with the Jpeg format.
     * @param \SixLabors\ImageSharp\Image $source The image this method extends.
     * @param string $path The file path to save the image to.
     * @return void
     */
    public static function SaveAsJpeg($source, $path) {}

    /**
     * Saves the image to the given stream with the Jpeg format.
     * @param \SixLabors\ImageSharp\Image $source The image this method extends.
     * @param string $path The file path to save the image to.
     * @return \System\Threading\Tasks\Task A  representing the asynchronous operation.
     */
    public static function SaveAsJpegAsync($source, $path) {}

    /**
     * Saves the image to the given stream with the Png format.
     * @param \SixLabors\ImageSharp\Image $source The image this method extends.
     * @param string $path The file path to save the image to.
     * @return void
     */
    public static function SaveAsPng($source, $path) {}

    /**
     * Saves the image to the given stream with the Png format.
     * @param \SixLabors\ImageSharp\Image $source The image this method extends.
     * @param string $path The file path to save the image to.
     * @return \System\Threading\Tasks\Task A  representing the asynchronous operation.
     */
    public static function SaveAsPngAsync($source, $path) {}

    /**
     * Saves the image to the given stream with the Tga format.
     * @param \SixLabors\ImageSharp\Image $source The image this method extends.
     * @param string $path The file path to save the image to.
     * @return void
     */
    public static function SaveAsTga($source, $path) {}

    /**
     * Saves the image to the given stream with the Tga format.
     * @param \SixLabors\ImageSharp\Image $source The image this method extends.
     * @param string $path The file path to save the image to.
     * @return \System\Threading\Tasks\Task A  representing the asynchronous operation.
     */
    public static function SaveAsTgaAsync($source, $path) {}

    /**
     * Writes the image to the given stream using the currently loaded image format.
     * @param \SixLabors\ImageSharp\Image $source The source image.
     * @param string $path The file path to save the image to.
     * @return void
     */
    public static function Save($source, $path) {}

    /**
     * Writes the image to the given stream using the currently loaded image format.
     * @param \SixLabors\ImageSharp\Image $source The source image.
     * @param string $path The file path to save the image to.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests.
     * @return \System\Threading\Tasks\Task A  representing the asynchronous operation.
     */
    public static function SaveAsync($source, $path, $cancellationToken = null) {}

    /**
     * Returns a Base64 encoded string from the given image. The result is prepended with a Data URI For example:
     * @param \SixLabors\ImageSharp\Image $source The source image
     * @param \SixLabors\ImageSharp\Formats\IImageFormat $format The format.
     * @return string The
     */
    public static function ToBase64String($source, $format) {}

}
