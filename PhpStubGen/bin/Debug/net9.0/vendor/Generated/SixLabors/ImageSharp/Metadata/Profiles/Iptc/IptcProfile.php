<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Metadata\Profiles\Iptc;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Metadata.Profiles.Iptc.IptcProfile
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an IPTC profile providing access to the collection of values.
 */
class IptcProfile
{
    /**
     * @var array
     * Gets the byte data of the IPTC profile.
     */
    public $Data;

    /**
     * @method bool RemoveValue(\SixLabors\ImageSharp\Metadata\Profiles\Iptc\IptcTag $tag, string $value)
     * @method void SetValue(\SixLabors\ImageSharp\Metadata\Profiles\Iptc\IptcTag $tag, \System\Text\Encoding $encoding, string $value, bool $strict)
     */
    /**
     * @return \SixLabors\ImageSharp\Metadata\Profiles\Iptc\IptcProfile
     */
    public function DeepClone() {}

    /**
     * Removes all values with the specified tag.
     * @param \SixLabors\ImageSharp\Metadata\Profiles\Iptc\IptcTag $tag The tag of the iptc value to remove.
     * @return bool True when the value was found and removed.
     */
    public function RemoveValue($tag) {}

    /**
     * Changes the encoding for all the values.
     * @param \System\Text\Encoding $encoding The encoding to use when storing the bytes.
     * @return void
     */
    public function SetEncoding($encoding) {}

    /**
     * Sets the value of the specified tag.
     * @param \SixLabors\ImageSharp\Metadata\Profiles\Iptc\IptcTag $tag The tag of the iptc value.
     * @param string $value The value.
     * @param bool $strict Indicates if length restrictions from the specification should be followed strictly. Defaults to true.
     * @return void
     */
    public function SetValue($tag, $value, $strict = null) {}

    /**
     * Makes sure the datetime is formatted according to the iptc specification.  A date will be formatted as CCYYMMDD, e.g. "19890317" for 17 March 1989. A time value will be formatted as HHMMSS±HHMM, e.g. "090000+0200" for 9 o'clock Berlin time, two hours ahead of UTC.
     * @param \SixLabors\ImageSharp\Metadata\Profiles\Iptc\IptcTag $tag The tag of the iptc value.
     * @param \System\DateTimeOffset $dateTimeOffset The datetime.
     * @return void
     */
    public function SetDateTimeValue($tag, $dateTimeOffset) {}

    /**
     * Updates the data of the profile.
     * @return void
     */
    public function UpdateData() {}

}
