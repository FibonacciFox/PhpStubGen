<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.Image
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Image extends \System\MarshalByRefObject implements \System\ICloneable, \System\IDisposable, \System\Runtime\Serialization\ISerializable
{
    /**
     * @var int
     */
    public $Flags;

    /**
     * @var array
     */
    public $FrameDimensionsList;

    /**
     * @var int
     */
    public $Height;

    /**
     * @var float
     */
    public $HorizontalResolution;

    /**
     * @var \System\Drawing\Imaging\ColorPalette
     */
    public $Palette;

    /**
     * @var \System\Drawing\SizeF
     */
    public $PhysicalDimension;

    /**
     * @var \System\Drawing\Imaging\PixelFormat
     */
    public $PixelFormat;

    /**
     * @var array
     */
    public $PropertyIdList;

    /**
     * @var array
     */
    public $PropertyItems;

    /**
     * @var \System\Drawing\Imaging\ImageFormat
     */
    public $RawFormat;

    /**
     * @var \System\Drawing\Size
     */
    public $Size;

    /**
     * @var \System\Object
     */
    public $Tag;

    /**
     * @var float
     */
    public $VerticalResolution;

    /**
     * @var int
     */
    public $Width;

    /**
     * @method \System\Drawing\Image FromFile(string $filename, bool $useEmbeddedColorManagement)
     * @method \System\Drawing\Bitmap FromHbitmap(\System\IntPtr $hbitmap, \System\IntPtr $hpalette)
     * @method \System\Drawing\Image FromStream(\System\IO\Stream $stream, bool $useEmbeddedColorManagement)
     * @method \System\Drawing\Image FromStream(\System\IO\Stream $stream, bool $useEmbeddedColorManagement, bool $validateImageData)
     * @method void Save(\System\IO\Stream $stream, \System\Drawing\Imaging\ImageCodecInfo $encoder, \System\Drawing\Imaging\EncoderParameters $encoderParams)
     * @method void Save(\System\IO\Stream $stream, \System\Drawing\Imaging\ImageFormat $format)
     * @method void Save(string $filename, \System\Drawing\Imaging\ImageCodecInfo $encoder, \System\Drawing\Imaging\EncoderParameters $encoderParams)
     * @method void Save(string $filename, \System\Drawing\Imaging\ImageFormat $format)
     * @method void SaveAdd(\System\Drawing\Image $image, \System\Drawing\Imaging\EncoderParameters $encoderParams)
     */
    /**
     * @return \System\Object
     */
    public function Clone() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param string $filename
     * @return \System\Drawing\Image
     */
    public static function FromFile($filename) {}

    /**
     * @param \System\IntPtr $hbitmap
     * @return \System\Drawing\Bitmap
     */
    public static function FromHbitmap($hbitmap) {}

    /**
     * @param \System\IO\Stream $stream
     * @return \System\Drawing\Image
     */
    public static function FromStream($stream) {}

    /**
     * @param \System\Guid $encoder
     * @return \System\Drawing\Imaging\EncoderParameters
     */
    public function GetEncoderParameterList($encoder) {}

    /**
     * @param \System\Drawing\Imaging\FrameDimension $dimension
     * @return int
     */
    public function GetFrameCount($dimension) {}

    /**
     * @param \System\Drawing\Imaging\PixelFormat $pixfmt
     * @return int
     */
    public static function GetPixelFormatSize($pixfmt) {}

    /**
     * @param int $propid
     * @return \System\Drawing\Imaging\PropertyItem
     */
    public function GetPropertyItem($propid) {}

    /**
     * @param int $thumbWidth
     * @param int $thumbHeight
     * @param \System\Drawing\Image\GetThumbnailImageAbort $callback
     * @param \System\IntPtr $callbackData
     * @return \System\Drawing\Image
     */
    public function GetThumbnailImage($thumbWidth, $thumbHeight, $callback, $callbackData) {}

    /**
     * @param \System\Drawing\Imaging\PixelFormat $pixfmt
     * @return bool
     */
    public static function IsAlphaPixelFormat($pixfmt) {}

    /**
     * @param \System\Drawing\Imaging\PixelFormat $pixfmt
     * @return bool
     */
    public static function IsCanonicalPixelFormat($pixfmt) {}

    /**
     * @param \System\Drawing\Imaging\PixelFormat $pixfmt
     * @return bool
     */
    public static function IsExtendedPixelFormat($pixfmt) {}

    /**
     * @param int $propid
     * @return void
     */
    public function RemovePropertyItem($propid) {}

    /**
     * @param \System\Drawing\RotateFlipType $rotateFlipType
     * @return void
     */
    public function RotateFlip($rotateFlipType) {}

    /**
     * @param string $filename
     * @return void
     */
    public function Save($filename) {}

    /**
     * @param \System\Drawing\Imaging\EncoderParameters $encoderParams
     * @return void
     */
    public function SaveAdd($encoderParams) {}

    /**
     * @param \System\Drawing\Imaging\FrameDimension $dimension
     * @param int $frameIndex
     * @return int
     */
    public function SelectActiveFrame($dimension, $frameIndex) {}

    /**
     * @param \System\Drawing\Imaging\PropertyItem $propitem
     * @return void
     */
    public function SetPropertyItem($propitem) {}

    /**
     * @param \System\Runtime\Serialization\SerializationInfo $info
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @return void
     */
    public function GetObjectData($info, $context) {}

}
