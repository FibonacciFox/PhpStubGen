<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Metadata\Profiles\Iptc;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Metadata.Profiles.Iptc.IptcValue
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a single value of the IPTC profile.
 */
class IptcValue
{
    /**
     * @var \System\Text\Encoding
     * Gets or sets the encoding to use for the Value.
     */
    public $Encoding;

    /**
     * @var \SixLabors\ImageSharp\Metadata\Profiles\Iptc\IptcTag
     * Gets the tag of the iptc value.
     */
    public $Tag;

    /**
     * @var bool
     * Gets or sets a value indicating whether to be enforce value length restrictions according to the specification.
     */
    public $Strict;

    /**
     * @var string
     * Gets or sets the value.
     */
    public $Value;

    /**
     * @var int
     * Gets the length of the value.
     */
    public $Length;

    /**
     * @method bool Equals(\SixLabors\ImageSharp\Metadata\Profiles\Iptc\IptcValue $other)
     * @method string ToString(\System\Text\Encoding $encoding)
     */
    /**
     * @return \SixLabors\ImageSharp\Metadata\Profiles\Iptc\IptcValue
     */
    public function DeepClone() {}

    /**
     * Determines whether the specified object is equal to the current .
     * @param \System\Object $obj The object to compare this  with.
     * @return bool True when the specified object is equal to the current .
     */
    public function Equals($obj) {}

    /**
     * Serves as a hash of this type.
     * @return int A hash code for the current instance.
     */
    public function GetHashCode() {}

    /**
     * Converts this instance to a byte array.
     * @return array A  array.
     */
    public function ToByteArray() {}

    /**
     * Returns a string that represents the current value.
     * @return string A string that represents the current value.
     */
    public function ToString() {}

}
