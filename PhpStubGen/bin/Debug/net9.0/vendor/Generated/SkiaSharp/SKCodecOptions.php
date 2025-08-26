<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKCodecOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Additional options to pass to  or one of the overloads that accepts a .
 */
class SKCodecOptions extends \System\ValueType
{
    /**
     * @var \SkiaSharp\SKZeroInitialized
     * Gets or sets the zero-initialization.
     */
    public $ZeroInitialized;

    /**
     * @var bool
     * Gets a value indicating whether the options has a subset rectangle.
     */
    public $HasSubset;

    /**
     * @var int
     * Gets or sets the frame to decode.
     */
    public $FrameIndex;

    /**
     * @var int
     * Gets or sets a value indicating which frame, if any, the destination bitmap already contains.
     */
    public $PriorFrame;

    /**
     * @var \SkiaSharp\SKTransferFunctionBehavior
     * Gets or sets a value indicating whether the decode should do a linear premultiply or a legacy premultiply.
     */
    public $PremulBehavior;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * To be added.
     * @param \SkiaSharp\SKCodecOptions $obj To be added.
     * @return bool To be added.
     */
    public function Equals($obj) {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function GetHashCode() {}

}
