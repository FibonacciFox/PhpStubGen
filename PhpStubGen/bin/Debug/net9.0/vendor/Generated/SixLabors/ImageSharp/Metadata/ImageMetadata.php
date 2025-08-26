<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Metadata;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Metadata.ImageMetadata
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates the metadata of an image.
 */
class ImageMetadata
{
    /**
     * @var float
     * Gets or sets the resolution of the image in x- direction. It is defined as the number of dots per inch and should be an positive value.
     */
    public $HorizontalResolution;

    /**
     * @var float
     * Gets or sets the resolution of the image in y- direction. It is defined as the number of dots per inch and should be an positive value.
     */
    public $VerticalResolution;

    /**
     * @var \SixLabors\ImageSharp\Metadata\PixelResolutionUnit
     * Gets or sets unit of measure used when reporting resolution. 00 : No units; width:height pixel aspect ratio = Ydensity:Xdensity 01 : Pixels per inch (2.54 cm) 02 : Pixels per centimeter 03 : Pixels per meter
     */
    public $ResolutionUnits;

    /**
     * @var \SixLabors\ImageSharp\Metadata\Profiles\Exif\ExifProfile
     * Gets or sets the Exif profile.
     */
    public $ExifProfile;

    /**
     * @var \SixLabors\ImageSharp\Metadata\Profiles\Icc\IccProfile
     * Gets or sets the list of ICC profiles.
     */
    public $IccProfile;

    /**
     * @var \SixLabors\ImageSharp\Metadata\Profiles\Iptc\IptcProfile
     * Gets or sets the iptc profile.
     */
    public $IptcProfile;

    /**
     * @return \SixLabors\ImageSharp\Metadata\ImageMetadata
     */
    public function DeepClone() {}

}
