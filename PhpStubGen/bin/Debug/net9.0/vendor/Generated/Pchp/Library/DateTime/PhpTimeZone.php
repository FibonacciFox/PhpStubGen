<?php
declare(strict_types=1);

namespace Pchp\Library\DateTime;

/**
 * Stub generated from .NET type Pchp.Library.DateTime.PhpTimeZone
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides timezone information for PHP functions.
 */
abstract class PhpTimeZone
{
    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $zoneName
     * @return bool
     */
    public static function date_default_timezone_set($ctx, $zoneName) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return string
     */
    public static function date_default_timezone_get($ctx) {}

    /**
     * Alias to .
     * @param \Pchp\Library\DateTime\DateTimeInterface $dt
     * @return \Pchp\Library\DateTime\DateTimeZone
     */
    public static function date_timezone_get($dt) {}

    /**
     * Alias to .
     * @param \Pchp\Library\DateTime\DateTime $dt
     * @param \Pchp\Library\DateTime\DateTimeZone $timezone
     * @return \Pchp\Library\DateTime\DateTime
     */
    public static function date_timezone_set($dt, $timezone) {}

    /**
     * Returns a numerically indexed array containing all defined timezone identifiers.
     * @param int $what
     * @param string $country
     * @return \Pchp\Core\PhpArray
     */
    public static function timezone_identifiers_list($what = null, $country = null) {}

    /**
     * Gets the version of used the time zone database.
     * @return string
     */
    public static function timezone_version_get() {}

    /**
     * Returns associative array containing dst, offset and the timezone name. Alias to .
     * @return \Pchp\Core\PhpArray
     */
    public static function timezone_abbreviations_list() {}

    /**
     * Returns the timezone name from abbreviation.
     * @param string $abbr
     * @param int $gmtOffset
     * @param int $isdst
     * @return string
     */
    public static function timezone_name_from_abbr($abbr, $gmtOffset = null, $isdst = null) {}

    /**
     * Alias of new
     * @param string $timezone
     * @return \Pchp\Library\DateTime\DateTimeZone
     */
    public static function timezone_open($timezone) {}

    /**
     * Alias of
     * @param \Pchp\Library\DateTime\DateTimeZone $timezone
     * @param \Pchp\Library\DateTime\DateTime $datetime
     * @return int
     */
    public static function timezone_offset_get($timezone, $datetime) {}

    /**
     * @param \Pchp\Library\DateTime\DateTimeZone $timezone
     * @param int $timestamp_begin
     * @param int $timestamp_end
     * @return \Pchp\Core\PhpArray
     */
    public static function timezone_transitions_get($timezone, $timestamp_begin = null, $timestamp_end = null) {}

    /**
     * Returns location information for a timezone.
     * @param \Pchp\Library\DateTime\DateTimeZone $object
     * @return \Pchp\Core\PhpArray
     */
    public static function timezone_location_get($object) {}

    /**
     * Alias to
     * @param \Pchp\Library\DateTime\DateTimeZone $object
     * @return string
     */
    public static function timezone_name_get($object) {}

}
