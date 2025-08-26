<?php
declare(strict_types=1);

namespace Pchp\Library\DateTime;

/**
 * Stub generated from .NET type Pchp.Library.DateTime.DateTimeZone
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Representation of time zone.
 */
class DateTimeZone implements \Pchp\Core\IPhpCloneable
{
    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $timezone_name
     * @return void
     */
    public function __construct($ctx, $timezone_name) {}

    /**
     * Returns location information for a timezone, including country code, latitude/longitude and comments.
     * @return \Pchp\Core\PhpArray
     */
    public function getLocation() {}

    /**
     * @return string
     */
    public function getName() {}

    /**
     * @param \Pchp\Library\DateTime\DateTime $datetime
     * @return int
     */
    public function getOffset($datetime) {}

    /**
     * @param int $timestamp_begin
     * @param int $timestamp_end
     * @return \Pchp\Core\PhpArray
     */
    public function getTransitions($timestamp_begin = null, $timestamp_end = null) {}

    /**
     * Returns associative array containing dst, offset and the timezone name.
     * @return \Pchp\Core\PhpArray
     */
    public static function listAbbreviations() {}

    /**
     * @param int $what
     * @param string $country
     * @return \Pchp\Core\PhpArray
     */
    public static function listIdentifiers($what = null, $country = null) {}

    /**
     * Returns the object clone.
     * @return \System\Object
     */
    public function Clone() {}

}
