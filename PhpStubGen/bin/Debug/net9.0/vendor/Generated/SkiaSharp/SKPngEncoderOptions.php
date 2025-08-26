<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKPngEncoderOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Options to control the PNG encoding.
 */
class SKPngEncoderOptions extends \System\ValueType
{
    /**
     * @var \SkiaSharp\SKPngEncoderFilterFlags
     * Gets or sets the filtering flags.
     */
    public $FilterFlags;

    /**
     * @var int
     * Gets or sets the compression level in the range 0..9.
     */
    public $ZLibLevel;

    /**
     * @var \SkiaSharp\SKTransferFunctionBehavior
     * Gets or sets the unpremultiplication behavior if the input is premultiplied.
     */
    public $UnpremulBehavior;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * To be added.
     * @param \SkiaSharp\SKPngEncoderOptions $obj To be added.
     * @return bool To be added.
     */
    public function Equals($obj) {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function GetHashCode() {}

}
