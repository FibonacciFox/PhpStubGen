<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKJpegEncoderOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Options to control the JPEG encoding.
 */
class SKJpegEncoderOptions extends \System\ValueType
{
    /**
     * @var \SkiaSharp\SKTransferFunctionBehavior
     * Gets or sets the behavior when blending alpha.
     */
    public $BlendBehavior;

    /**
     * @var int
     * Gets or sets the quality of the encoding in the range 0 to 100.
     */
    public $Quality;

    /**
     * @var \SkiaSharp\SKJpegEncoderDownsample
     * Gets or sets the downsampling factor for the U and V components.
     */
    public $Downsample;

    /**
     * @var \SkiaSharp\SKJpegEncoderAlphaOption
     * Gets or sets the value to control how alpha is handled.
     */
    public $AlphaOption;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * To be added.
     * @param \SkiaSharp\SKJpegEncoderOptions $obj To be added.
     * @return bool To be added.
     */
    public function Equals($obj) {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function GetHashCode() {}

}
