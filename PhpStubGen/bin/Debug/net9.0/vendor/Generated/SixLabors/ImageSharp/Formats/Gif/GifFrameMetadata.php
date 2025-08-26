<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Gif;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Gif.GifFrameMetadata
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides Gif specific metadata information for the image frame.
 */
class GifFrameMetadata implements \SixLabors\ImageSharp\IDeepCloneable
{
    /**
     * @var int
     * Gets or sets the length of the color table for paletted images. If not 0, then this field indicates the maximum number of colors to use when quantizing the image frame.
     */
    public $ColorTableLength;

    /**
     * @var int
     * Gets or sets the frame delay for animated images. If not 0, when utilized in Gif animation, this field specifies the number of hundredths (1/100) of a second to wait before continuing with the processing of the Data Stream. The clock starts ticking immediately after the graphic is rendered.
     */
    public $FrameDelay;

    /**
     * @var \SixLabors\ImageSharp\Formats\Gif\GifDisposalMethod
     * Gets or sets the disposal method for animated images. Primarily used in Gif animation, this field indicates the way in which the graphic is to be treated after being displayed.
     */
    public $DisposalMethod;

    /**
     * @return \SixLabors\ImageSharp\IDeepCloneable
     */
    public function DeepClone() {}

}
