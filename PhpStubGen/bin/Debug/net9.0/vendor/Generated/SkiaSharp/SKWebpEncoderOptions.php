<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKWebpEncoderOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Options to control the WEBP encoding.
 */
class SKWebpEncoderOptions extends \System\ValueType
{
    /**
     * @var \SkiaSharp\SKTransferFunctionBehavior
     * Gets or sets the unpremultiplication behavior if the input is premultiplied.
     */
    public $UnpremulBehavior;

    /**
     * @var \SkiaSharp\SKWebpEncoderCompression
     * Gets or sets the compression level.
     */
    public $Compression;

    /**
     * @var float
     * Gets or sets the quality of the encoding.
     */
    public $Quality;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * To be added.
     * @param \SkiaSharp\SKWebpEncoderOptions $obj To be added.
     * @return bool To be added.
     */
    public function Equals($obj) {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function GetHashCode() {}

}
