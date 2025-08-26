<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Metadata\Profiles\Icc;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Metadata.Profiles.Icc.IccProfile
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an ICC profile
 */
class IccProfile
{
    /**
     * @var \SixLabors\ImageSharp\Metadata\Profiles\Icc\IccProfileHeader
     * Gets or sets the profile header
     */
    public $Header;

    /**
     * @var array
     * Gets the actual profile data
     */
    public $Entries;

    /**
     * @return \SixLabors\ImageSharp\Metadata\Profiles\Icc\IccProfile
     */
    public function DeepClone() {}

    /**
     * Calculates the MD5 hash value of an ICC profile
     * @param array $data The data of which to calculate the hash value
     * @return \SixLabors\ImageSharp\Metadata\Profiles\Icc\IccProfileId The calculated hash
     */
    public static function CalculateHash($data) {}

    /**
     * Checks for signs of a corrupt profile.
     * @return bool True if the profile is valid; False otherwise
     */
    public function CheckIsValid() {}

    /**
     * Converts this instance to a byte array.
     * @return array The
     */
    public function ToByteArray() {}

}
