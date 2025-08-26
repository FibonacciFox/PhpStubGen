<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Metadata\Profiles\Iptc;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Metadata.Profiles.Iptc.IptcTagExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods for IPTC tags.
 */
abstract class IptcTagExtensions
{
    /**
     * Maximum length of the IPTC value with the given tag according to the specification.
     * @param \SixLabors\ImageSharp\Metadata\Profiles\Iptc\IptcTag $tag The tag to check the max length for.
     * @return int The maximum length.
     */
    public static function MaxLength($tag) {}

    /**
     * Determines if the given tag can be repeated according to the specification.
     * @param \SixLabors\ImageSharp\Metadata\Profiles\Iptc\IptcTag $tag The tag to check.
     * @return bool True, if the tag can occur multiple times.
     */
    public static function IsRepeatable($tag) {}

    /**
     * Determines if the tag is a datetime tag which needs to be formatted as CCYYMMDD.
     * @param \SixLabors\ImageSharp\Metadata\Profiles\Iptc\IptcTag $tag The tag to check.
     * @return bool True, if its a datetime tag.
     */
    public static function IsDate($tag) {}

    /**
     * Determines if the tag is a time tag which need to be formatted as HHMMSS±HHMM.
     * @param \SixLabors\ImageSharp\Metadata\Profiles\Iptc\IptcTag $tag The tag to check.
     * @return bool True, if its a time tag.
     */
    public static function IsTime($tag) {}

}
