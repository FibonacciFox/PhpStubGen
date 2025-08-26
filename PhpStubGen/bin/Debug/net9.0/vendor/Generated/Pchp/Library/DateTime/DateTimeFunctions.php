<?php
declare(strict_types=1);

namespace Pchp\Library\DateTime;

/**
 * Stub generated from .NET type Pchp.Library.DateTime.DateTimeFunctions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DateTimeFunctions
{
    /**
     * @method string date(\Pchp\Core\Context $ctx, string $format, int $timestamp)
     * @method string gmdate(string $format, int $timestamp)
     * @method int idate(\Pchp\Core\Context $ctx, string $format, int $timestamp)
     * @method string strftime(\Pchp\Core\Context $ctx, string $format, int $timestamp)
     * @method string gmstrftime(\Pchp\Core\Context $ctx, string $format, int $timestamp)
     * @method int gmmktime(int $hour)
     * @method int gmmktime(int $hour, int $minute)
     * @method int gmmktime(int $hour, int $minute, int $second)
     * @method int gmmktime(int $hour, int $minute, int $second, int $month)
     * @method int gmmktime(int $hour, int $minute, int $second, int $month, int $day)
     * @method int gmmktime(int $hour, int $minute, int $second, int $month, int $day, int $year, int $dummy)
     * @method int gmmktime(int $hour, int $minute, int $second, int $month, int $day, int $year)
     * @method int mktime(\Pchp\Core\Context $ctx, int $hour)
     * @method int mktime(\Pchp\Core\Context $ctx, int $hour, int $minute)
     * @method int mktime(\Pchp\Core\Context $ctx, int $hour, int $minute, int $second)
     * @method int mktime(\Pchp\Core\Context $ctx, int $hour, int $minute, int $second, int $month)
     * @method int mktime(\Pchp\Core\Context $ctx, int $hour, int $minute, int $second, int $month, int $day)
     * @method int mktime(\Pchp\Core\Context $ctx, int $hour, int $minute, int $second, int $month, int $day, int $year)
     * @method int mktime(\Pchp\Core\Context $ctx, int $hour, int $minute, int $second, int $month, int $day, int $year, int $daylightSaving)
     * @method \Pchp\Core\PhpArray getdate(\Pchp\Core\Context $ctx, int $timestamp)
     * @method \Pchp\Core\PhpArray localtime(\Pchp\Core\Context $ctx, int $timestamp, bool $returnAssociative)
     * @method int strtotime(\Pchp\Core\Context $ctx, string $datetime, int $baseTimestamp)
     */
    /**
     * @param \Pchp\Library\DateTime\DateTime $datetime
     * @param string $format
     * @return string
     */
    public static function date_format($datetime, $format) {}

    /**
     * Alias of new  but not throwing exception.
     * @param \Pchp\Core\Context $ctx
     * @param string $time
     * @param \Pchp\Library\DateTime\DateTimeZone $timezone
     * @return \Pchp\Library\DateTime\DateTime
     */
    public static function date_create($ctx, $time = null, $timezone = null) {}

    /**
     * Alias of new  but not throwing exception.
     * @param \Pchp\Core\Context $ctx
     * @param string $time
     * @param \Pchp\Library\DateTime\DateTimeZone $timezone
     * @return \Pchp\Library\DateTime\DateTimeImmutable
     */
    public static function date_create_immutable($ctx, $time = null, $timezone = null) {}

    /**
     * Returns new DateTime object formatted according to the specified format.
     * @param \Pchp\Core\Context $ctx reference.
     * @param string $format The format that the passed in string should be in.
     * @param string $time String representing the time.
     * @param \Pchp\Library\DateTime\DateTimeZone $timezone A DateTimeZone object representing the desired time zone.
     * @return \Pchp\Library\DateTime\DateTime
     */
    public static function date_create_from_format($ctx, $format, $time, $timezone = null) {}

    /**
     * Returns new  object formatted according to the specified format.
     * @param \Pchp\Core\Context $ctx reference.
     * @param string $format The format that the passed in string should be in.
     * @param string $time String representing the time.
     * @param \Pchp\Library\DateTime\DateTimeZone $timezone A DateTimeZone object representing the desired time zone.
     * @return \Pchp\Library\DateTime\DateTimeImmutable
     */
    public static function date_create_immutable_from_format($ctx, $format, $time, $timezone = null) {}

    /**
     * Alias of DateTime::getOffset().
     * @param \Pchp\Library\DateTime\DateTime $datetime
     * @return int
     */
    public static function date_offset_get($datetime) {}

    /**
     * Alias of DateTime::modify().
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Library\DateTime\DateTime $datetime
     * @param string $modify
     * @return \Pchp\Library\DateTime\DateTime
     */
    public static function date_modify($ctx, $datetime, $modify) {}

    /**
     * Alias of
     * @param \Pchp\Library\DateTime\DateTime $object
     * @param \Pchp\Library\DateTime\DateInterval $interval
     * @return \Pchp\Library\DateTime\DateTime
     */
    public static function date_add($object, $interval) {}

    /**
     * Subtracts an amount of days, months, years, hours, minutes and seconds from a DateTime object.
     * @param \Pchp\Library\DateTime\DateTime $object
     * @param \Pchp\Library\DateTime\DateInterval $interval
     * @return \Pchp\Library\DateTime\DateTime
     */
    public static function date_sub($object, $interval) {}

    /**
     * Returns the difference between two DateTime objects.
     * @param \Pchp\Library\DateTime\DateTimeInterface $datetime1
     * @param \Pchp\Library\DateTime\DateTimeInterface $datetime2
     * @param bool $absolute
     * @return \Pchp\Library\DateTime\DateInterval
     */
    public static function date_diff($datetime1, $datetime2, $absolute = null) {}

    /**
     * Sets the date and time based on an Unix timestamp.
     * @param \Pchp\Library\DateTime\DateTime $object
     * @param int $unixtimestamp
     * @return \Pchp\Library\DateTime\DateTime Returns the  object for method chaining.
     */
    public static function date_timestamp_set($object, $unixtimestamp) {}

    /**
     * Gets the date and time as Unix timestamp.
     * @param \Pchp\Library\DateTime\DateTime $object
     * @return int
     */
    public static function date_timestamp_get($object) {}

    /**
     * Alias to .
     * @param \Pchp\Library\DateTime\DateTime $object
     * @param int $hour
     * @param int $minute
     * @param int $second
     * @return \Pchp\Library\DateTime\DateTime
     */
    public static function date_time_set($object, $hour, $minute, $second) {}

    /**
     * Alias to .
     * @param \Pchp\Library\DateTime\DateTime $object
     * @param int $year
     * @param int $month
     * @param int $day
     * @return \Pchp\Library\DateTime\DateTime
     */
    public static function date_date_set($object, $year, $month, $day) {}

    /**
     * Alias to .
     * @param \Pchp\Library\DateTime\DateTime $object
     * @param int $year
     * @param int $week
     * @param int $day
     * @return \Pchp\Library\DateTime\DateTime
     */
    public static function date_isodate_set($object, $year, $week, $day = null) {}

    /**
     * Returns the warnings and errors.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray
     */
    public static function date_get_last_errors($ctx) {}

    /**
     * Returns a string formatted according to the given format string using the current local time.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $format Format definition for output.
     * @return string Formatted string.
     */
    public static function date($ctx, $format) {}

    /**
     * Identical to the date() function except that the time returned is Greenwich Mean Time (GMT)
     * @param string $format Format definition for output.
     * @return string Formatted string.
     */
    public static function gmdate($format) {}

    /**
     * Returns a part of current time.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $format Format definition for output.
     * @return int Part of the date, e.g. month or hours.
     */
    public static function idate($ctx, $format) {}

    /**
     * Alias of .
     * @param string $time
     * @return \Pchp\Library\DateTime\DateInterval
     */
    public static function date_interval_create_from_date_string($time) {}

    /**
     * Alias to .
     * @param \Pchp\Library\DateTime\DateInterval $object
     * @param string $format
     * @return string
     */
    public static function date_interval_format($object, $format) {}

    /**
     * Get info about given date formatted according to the specified format.
     * @param \Pchp\Core\Context $ctx
     * @param string $format
     * @param string $date
     * @return \Pchp\Core\PhpArray
     */
    public static function date_parse_from_format($ctx, $format, $date) {}

    /**
     * Returns a string formatted according to the given format string using the current local time.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $format Format of the string.
     * @return string Formatted string representing date and time.
     */
    public static function strftime($ctx, $format) {}

    /**
     * Behaves the same as strftime except that the time returned is Greenwich Mean Time (GMT).
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $format Format of the string.
     * @return string Formatted string representing date and time.
     */
    public static function gmstrftime($ctx, $format) {}

    /**
     * @return int
     */
    public static function gmmktime() {}

    /**
     * Returns the Unix timestamp for current time.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @return int Unix timestamp.
     */
    public static function mktime($ctx) {}

    /**
     * Returns TRUE if the date given is valid; otherwise returns FALSE. Checks the validity of the date formed by the arguments.
     * @param int $month Month
     * @param int $day Day
     * @param int $year Year
     * @return bool True if the date is valid, false otherwise.
     */
    public static function checkdate($month, $day, $year) {}

    /**
     * Returns an associative array containing the date information of the current local time.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray Associative array with date information.
     */
    public static function getdate($ctx) {}

    /**
     * The localtime() function returns an array identical to that of the structure returned by the C function call. Current time is used, regular numericaly indexed array is returned.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray Array containing values specifying the date and time.
     */
    public static function localtime($ctx) {}

    /**
     * Parses a string containing an English date format into a UNIX timestamp relative to the current time.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $datetime String containing time definition
     * @return int Number of seconds since 1/1/1970 or -1 on failure.
     */
    public static function strtotime($ctx, $datetime) {}

    /**
     * Returns associative array with detailed info about given date.
     * @param \Pchp\Core\Context $ctx
     * @param string $time
     * @return \Pchp\Core\PhpArray Returns array with information about the parsed date on success.
     */
    public static function date_parse($ctx, $time) {}

    /**
     * Returns the current time measured in the number of seconds since the Unix Epoch (January 1 1970 00:00:00 GMT).
     * @return int Number of seconds since 1970.
     */
    public static function time() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param int $timestamp
     * @param \Pchp\Library\DateTime\DateTimeFunctions\TimeFormats $format
     * @param float $latitude
     * @param float $longitude
     * @param float $zenith
     * @param float $offset
     * @return \Pchp\Core\PhpValue
     */
    public static function date_sunrise($ctx, $timestamp, $format = null, $latitude = null, $longitude = null, $zenith = null, $offset = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param int $timestamp
     * @param \Pchp\Library\DateTime\DateTimeFunctions\TimeFormats $format
     * @param float $latitude
     * @param float $longitude
     * @param float $zenith
     * @param float $offset
     * @return \Pchp\Core\PhpValue
     */
    public static function date_sunset($ctx, $timestamp, $format = null, $latitude = null, $longitude = null, $zenith = null, $offset = null) {}

}
