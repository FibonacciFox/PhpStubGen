<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKCodecFrameInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Information about individual frames in a multi-framed image.
 */
class SKCodecFrameInfo extends \System\ValueType
{
    /**
     * @var int
     * Gets or sets the frame that this frame needs to be blended with, or -1.
     */
    public $RequiredFrame;

    /**
     * @var int
     * Gets or sets the number of milliseconds to show this frame.
     */
    public $Duration;

    /**
     * @var bool
     * Gets or sets a value indicating whether the end marker for this frame is contained in the stream.
     */
    public $FullyRecieved;

    /**
     * @var \SkiaSharp\SKAlphaType
     * Gets or sets a value indicating the frame's alpha value.
     */
    public $AlphaType;

    /**
     * @var \SkiaSharp\SKCodecAnimationDisposalMethod
     * Gets or sets the method indicating how the current frame should be modified before decoding the next one.
     */
    public $DisposalMethod;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * To be added.
     * @param \SkiaSharp\SKCodecFrameInfo $obj To be added.
     * @return bool To be added.
     */
    public function Equals($obj) {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function GetHashCode() {}

}
