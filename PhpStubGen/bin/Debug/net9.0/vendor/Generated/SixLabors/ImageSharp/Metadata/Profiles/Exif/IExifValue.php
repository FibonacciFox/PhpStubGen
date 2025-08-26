<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Metadata\Profiles\Exif;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Metadata.Profiles.Exif.IExifValue
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A value of the exif profile.
 */
interface IExifValue
{
    /**
     * @property \SixLabors\ImageSharp\Metadata\Profiles\Exif\ExifDataType $DataType Gets the data type of the exif value.
     * @property bool $IsArray Gets a value indicating whether the value is an array.
     * @property \SixLabors\ImageSharp\Metadata\Profiles\Exif\ExifTag $Tag Gets the tag of the exif value.
     */
    /**
     * Gets the value of this exif value.
     * @return \System\Object The value of this exif value.
     */
    public function GetValue();

    /**
     * Sets the value of this exif value.
     * @param \System\Object $value The value of this exif value.
     * @return bool A value indicating whether the value could be set.
     */
    public function TrySetValue($value);

}
