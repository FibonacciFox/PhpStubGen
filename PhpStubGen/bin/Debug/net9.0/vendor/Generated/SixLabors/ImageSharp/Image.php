<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Image
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates an image, which consists of the pixel data for a graphics image and its attributes. For the non-generic  type, the pixel type is only known at runtime. is always implemented by a pixel-specific  instance.
 */
abstract class Image implements \SixLabors\ImageSharp\IImage, \SixLabors\ImageSharp\Advanced\IConfigurationProvider
{
    /**
     * @var \SixLabors\ImageSharp\Formats\PixelTypeInfo
     */
    public $PixelType;

    /**
     * @var int
     */
    public $Width;

    /**
     * @var int
     */
    public $Height;

    /**
     * @var \SixLabors\ImageSharp\Metadata\ImageMetadata
     */
    public $Metadata;

    /**
     * @var \SixLabors\ImageSharp\ImageFrameCollection
     * Gets the frames of the image as (non-generic) .
     */
    public $Frames;

    /**
     * @method \SixLabors\ImageSharp\Formats\IImageFormat DetectFormat(\SixLabors\ImageSharp\Configuration $configuration, array $data)
     * @method \SixLabors\ImageSharp\Formats\IImageFormat DetectFormat(string $filePath)
     * @method \SixLabors\ImageSharp\Formats\IImageFormat DetectFormat(\SixLabors\ImageSharp\Configuration $configuration, string $filePath)
     * @method \SixLabors\ImageSharp\Formats\IImageFormat DetectFormat(\System\IO\Stream $stream)
     * @method \SixLabors\ImageSharp\Formats\IImageFormat DetectFormat(\SixLabors\ImageSharp\Configuration $configuration, \System\IO\Stream $stream)
     * @method \SixLabors\ImageSharp\IImageInfo Identify(string $filePath)
     * @method \SixLabors\ImageSharp\IImageInfo Identify(\System\IO\Stream $stream)
     * @method \SixLabors\ImageSharp\IImageInfo Identify(\SixLabors\ImageSharp\Configuration $configuration, \System\IO\Stream $stream)
     * @method \SixLabors\ImageSharp\Image Load(array $data, \SixLabors\ImageSharp\Formats\IImageDecoder $decoder)
     * @method \SixLabors\ImageSharp\Image Load(\SixLabors\ImageSharp\Configuration $configuration, array $data)
     * @method \SixLabors\ImageSharp\Image Load(\SixLabors\ImageSharp\Configuration $configuration, array $data, \SixLabors\ImageSharp\Formats\IImageDecoder $decoder)
     * @method \SixLabors\ImageSharp\Image Load(\SixLabors\ImageSharp\Configuration $configuration, string $path)
     * @method \SixLabors\ImageSharp\Image Load(\SixLabors\ImageSharp\Configuration $configuration, string $path, \SixLabors\ImageSharp\Formats\IImageDecoder $decoder)
     * @method \SixLabors\ImageSharp\Image Load(string $path, \SixLabors\ImageSharp\Formats\IImageDecoder $decoder)
     * @method \SixLabors\ImageSharp\Image Load(\System\IO\Stream $stream)
     * @method \SixLabors\ImageSharp\Image Load(\System\IO\Stream $stream, \SixLabors\ImageSharp\Formats\IImageDecoder $decoder)
     * @method \SixLabors\ImageSharp\Image Load(\SixLabors\ImageSharp\Configuration $configuration, \System\IO\Stream $stream, \SixLabors\ImageSharp\Formats\IImageDecoder $decoder)
     * @method \SixLabors\ImageSharp\Image Load(\SixLabors\ImageSharp\Configuration $configuration, \System\IO\Stream $stream)
     */
    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * Saves the image to the given stream using the given image encoder.
     * @param \System\IO\Stream $stream The stream to save the image to.
     * @param \SixLabors\ImageSharp\Formats\IImageEncoder $encoder The encoder to save the image with.
     * @return void
     */
    public function Save($stream, $encoder) {}

    /**
     * Saves the image to the given stream using the given image encoder.
     * @param \System\IO\Stream $stream The stream to save the image to.
     * @param \SixLabors\ImageSharp\Formats\IImageEncoder $encoder The encoder to save the image with.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests.
     * @return \System\Threading\Tasks\Task A  representing the asynchronous operation.
     */
    public function SaveAsync($stream, $encoder, $cancellationToken = null) {}

    /**
     * By reading the header on the provided byte array this calculates the images format.
     * @param array $data The byte array containing encoded image data to read the header from.
     * @return \SixLabors\ImageSharp\Formats\IImageFormat The format or null if none found.
     */
    public static function DetectFormat($data) {}

    /**
     * Reads the raw image information from the specified stream without fully decoding it.
     * @param array $data The byte array containing encoded image data to read the header from.
     * @return \SixLabors\ImageSharp\IImageInfo The  or null if suitable info detector not found.
     */
    public static function Identify($data) {}

    /**
     * Create a new instance of the  class from the given file.
     * @param string $path The file path to the image.
     * @return \SixLabors\ImageSharp\Image The .
     */
    public static function Load($path) {}

    /**
     * @return \SixLabors\ImageSharp\Configuration
     */
    public function get_Configuration() {}

}
