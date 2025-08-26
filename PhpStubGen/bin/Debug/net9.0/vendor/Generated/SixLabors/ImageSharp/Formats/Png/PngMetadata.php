<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Png;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Png.PngMetadata
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides Png specific metadata information for the image.
 */
class PngMetadata implements \SixLabors\ImageSharp\IDeepCloneable
{
    /**
     * @var float
     * Gets or sets the gamma value for the image.
     */
    public $Gamma;

    /**
     * @var bool
     * Gets or sets a value indicating whether the image contains a transparency chunk and markers were decoded.
     */
    public $HasTransparency;

    /**
     * @return \SixLabors\ImageSharp\IDeepCloneable
     */
    public function DeepClone() {}

}
