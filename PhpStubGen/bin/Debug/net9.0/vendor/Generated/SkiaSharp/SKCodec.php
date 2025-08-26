<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKCodec
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An abstraction layer directly on top of an image codec.
 */
class SKCodec extends \SkiaSharp\SKObject implements \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @var int
     * Gets the minimum number of bytes that must be buffered in stream input.
     */
    public static $MinBufferedBytesNeeded;

    /**
     * @var \SkiaSharp\SKImageInfo
     * Gets the image information from the codec.
     */
    public $Info;

    /**
     * @var \SkiaSharp\SKCodecOrigin
     * Gets the image origin from the codec.
     */
    public $Origin;

    /**
     * @var \SkiaSharp\SKEncodedOrigin
     * Gets the image origin from the codec.
     */
    public $EncodedOrigin;

    /**
     * @var \SkiaSharp\SKEncodedImageFormat
     * Gets the image encoding from the codec.
     */
    public $EncodedFormat;

    /**
     * @var array
     * Gets the image data from the codec using the current .
     */
    public $Pixels;

    /**
     * @var int
     * Gets the number of times to repeat, if this image is animated.
     */
    public $RepetitionCount;

    /**
     * @var int
     * Gets the number of frames in the encoded image.
     */
    public $FrameCount;

    /**
     * @var array
     * Gets information about the frames in the encoded image.
     */
    public $FrameInfo;

    /**
     * @var \SkiaSharp\SKCodecScanlineOrder
     * Gets the order in which scanlines will be returned by the scanline decoder.
     */
    public $ScanlineOrder;

    /**
     * @var int
     * Gets the y-coordinate of the next row to be returned by the scanline decoder.
     */
    public $NextScanline;

    /**
     * @method \SkiaSharp\SKCodecResult GetPixels(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels)
     * @method \SkiaSharp\SKCodecResult GetPixels(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels, \SkiaSharp\SKCodecOptions $options)
     * @method \SkiaSharp\SKCodecResult GetPixels(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels, int $rowBytes, \SkiaSharp\SKCodecOptions $options)
     * @method \SkiaSharp\SKCodecResult StartIncrementalDecode(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels, int $rowBytes, \SkiaSharp\SKCodecOptions $options)
     * @method \SkiaSharp\SKCodecResult StartScanlineDecode(\SkiaSharp\SKImageInfo $info, \SkiaSharp\SKCodecOptions $options)
     * @method \SkiaSharp\SKCodec Create(\System\IO\Stream $stream)
     * @method \SkiaSharp\SKCodec Create(\SkiaSharp\SKStream $stream)
     * @method \SkiaSharp\SKCodec Create(\SkiaSharp\SKData $data)
     */
    /**
     * Returns a size that approximately supports the desired scale factor.
     * @param float $desiredScale The desired scale factor.
     * @return \SkiaSharp\SKSizeI Returns a supported size.
     */
    public function GetScaledDimensions($desiredScale) {}

    /**
     * Decode the bitmap into the specified memory block.
     * @param \SkiaSharp\SKImageInfo $info The description of the desired output format expected by the caller.
     * @param array $pixels The memory block to hold the decoded bitmap, with a length of at least .
     * @return \SkiaSharp\SKCodecResult Returns  on success, or another value explaining the type of failure.
     */
    public function GetPixels($info, $pixels) {}

    /**
     * Prepare for an incremental decode with the specified options.
     * @param \SkiaSharp\SKImageInfo $info The image information of the destination. If the dimensions do not match those of , this implies a scale.
     * @param \System\IntPtr $pixels The memory to write to. Needs to be large enough to hold the subset, if present, or the full image.
     * @param int $rowBytes The stride of the memory to write to.
     * @return \SkiaSharp\SKCodecResult Returns  on success, or another value explaining the type of failure.
     */
    public function StartIncrementalDecode($info, $pixels, $rowBytes) {}

    /**
     * Start or continue the incremental decode.
     * @return \SkiaSharp\SKCodecResult Returns  if all lines requested in  have been completely decoded.  otherwise.
     */
    public function IncrementalDecode() {}

    /**
     * Prepare for a scanline decode.
     * @param \SkiaSharp\SKImageInfo $info The image information of the destination. If the dimensions do not match those of , this implies a scale.
     * @return \SkiaSharp\SKCodecResult Returns  on success, or another value explaining the type of failure.
     */
    public function StartScanlineDecode($info) {}

    /**
     * Writes the next set of scanlines into the destination.
     * @param \System\IntPtr $dst The memory location to store the scanlines.
     * @param int $countLines The number of lines to write.
     * @param int $rowBytes The number of bytes per row.
     * @return int Returns the number of lines successfully decoded.
     */
    public function GetScanlines($dst, $countLines, $rowBytes) {}

    /**
     * Skip the specified number of scanlines.
     * @param int $countLines The number of scanlines to skip.
     * @return bool Returns  if the scanlines were successfully skipped, otherwise  on failure (incomplete input, the number of lines is less than zero, read all the lines).
     */
    public function SkipScanlines($countLines) {}

    /**
     * Returns the output y-coordinate of the row that corresponds to an input y-coordinate.
     * @param int $inputScanline The scanline that is located in the encoded data.
     * @return int Returns the output y-coordinate of the row.
     */
    public function GetOutputScanline($inputScanline) {}

    /**
     * Creates a codec from the specified file.
     * @param string $filename The path to an encoded image on the file system.
     * @return \SkiaSharp\SKCodec Returns the new instance of the codec, or  if there was an error.
     */
    public static function Create($filename) {}

}
