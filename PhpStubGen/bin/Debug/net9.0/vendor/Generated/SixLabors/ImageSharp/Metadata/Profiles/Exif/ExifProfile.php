<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Metadata\Profiles\Exif;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Metadata.Profiles.Exif.ExifProfile
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an EXIF profile providing access to the collection of values.
 */
class ExifProfile
{
    /**
     * @var \SixLabors\ImageSharp\Metadata\Profiles\Exif\ExifParts
     * Gets or sets which parts will be written when the profile is added to an image.
     */
    public $Parts;

    /**
     * Removes the value with the specified tag.
     * @param \SixLabors\ImageSharp\Metadata\Profiles\Exif\ExifTag $tag The tag of the EXIF value.
     * @return bool The .
     */
    public function RemoveValue($tag) {}

    /**
     * Converts this instance to a byte array.
     * @return array The
     */
    public function ToByteArray() {}

    /**
     * @return \SixLabors\ImageSharp\Metadata\Profiles\Exif\ExifProfile
     */
    public function DeepClone() {}

}
