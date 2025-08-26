<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.ImageFormatManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Collection of Image Formats to be used in  class.
 */
class ImageFormatManager
{
    /**
     * Registers a new format provider.
     * @param \SixLabors\ImageSharp\Formats\IImageFormat $format The format to register as a known format.
     * @return void
     */
    public function AddImageFormat($format) {}

    /**
     * For the specified file extensions type find the e .
     * @param string $extension The extension to discover
     * @return \SixLabors\ImageSharp\Formats\IImageFormat The  if found otherwise null
     */
    public function FindFormatByFileExtension($extension) {}

    /**
     * For the specified mime type find the .
     * @param string $mimeType The mime-type to discover
     * @return \SixLabors\ImageSharp\Formats\IImageFormat The  if found; otherwise null
     */
    public function FindFormatByMimeType($mimeType) {}

    /**
     * Sets a specific image encoder as the encoder for a specific image format.
     * @param \SixLabors\ImageSharp\Formats\IImageFormat $imageFormat The image format to register the encoder for.
     * @param \SixLabors\ImageSharp\Formats\IImageEncoder $encoder The encoder to use,
     * @return void
     */
    public function SetEncoder($imageFormat, $encoder) {}

    /**
     * Sets a specific image decoder as the decoder for a specific image format.
     * @param \SixLabors\ImageSharp\Formats\IImageFormat $imageFormat The image format to register the encoder for.
     * @param \SixLabors\ImageSharp\Formats\IImageDecoder $decoder The decoder to use,
     * @return void
     */
    public function SetDecoder($imageFormat, $decoder) {}

    /**
     * Removes all the registered image format detectors.
     * @return void
     */
    public function ClearImageFormatDetectors() {}

    /**
     * Adds a new detector for detecting mime types.
     * @param \SixLabors\ImageSharp\Formats\IImageFormatDetector $detector The detector to add
     * @return void
     */
    public function AddImageFormatDetector($detector) {}

    /**
     * For the specified mime type find the decoder.
     * @param \SixLabors\ImageSharp\Formats\IImageFormat $format The format to discover
     * @return \SixLabors\ImageSharp\Formats\IImageDecoder The  if found otherwise null
     */
    public function FindDecoder($format) {}

    /**
     * For the specified mime type find the encoder.
     * @param \SixLabors\ImageSharp\Formats\IImageFormat $format The format to discover
     * @return \SixLabors\ImageSharp\Formats\IImageEncoder The  if found otherwise null
     */
    public function FindEncoder($format) {}

}
