<?php
declare(strict_types=1);

namespace Pchp\Library\DateTime;

/**
 * Stub generated from .NET type Pchp.Library.DateTime.DateTimeImmutable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Representation of date and time.
 */
class DateTimeImmutable implements \Pchp\Library\DateTime\DateTimeInterface, \Pchp\Core\IPhpComparable, \Pchp\Core\IPhpCloneable
{
    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $datetime
     * @param \Pchp\Library\DateTime\DateTimeZone $timezone
     * @return void
     */
    public function __construct($ctx, $datetime = null, $timezone = null) {}

    /**
     * @param string $format
     * @return string
     */
    public function format($format) {}

    /**
     * @return int
     */
    public function getOffset() {}

    /**
     * @return int
     */
    public function getTimestamp() {}

    /**
     * @param int $unixtimestamp
     * @return \Pchp\Library\DateTime\DateTimeImmutable
     */
    public function setTimestamp($unixtimestamp) {}

    /**
     * @return \Pchp\Library\DateTime\DateTimeZone
     */
    public function getTimezone() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $modify
     * @return \Pchp\Library\DateTime\DateTimeImmutable
     */
    public function modify($ctx, $modify) {}

    /**
     * @return void
     */
    public function __wakeup() {}

    /**
     * @param \Pchp\Library\DateTime\DateInterval $interval
     * @return \Pchp\Library\DateTime\DateTimeImmutable
     */
    public function add($interval) {}

    /**
     * @param \Pchp\Library\DateTime\DateInterval $interval
     * @return \Pchp\Library\DateTime\DateTimeImmutable
     */
    public function sub($interval) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $format
     * @param string $time
     * @param \Pchp\Library\DateTime\DateTimeZone $timezone
     * @return \Pchp\Library\DateTime\DateTimeImmutable
     */
    public static function createFromFormat($ctx, $format, $time, $timezone = null) {}

    /**
     * @param \Pchp\Library\DateTime\DateTime $datetime
     * @return \Pchp\Library\DateTime\DateTimeImmutable
     */
    public static function createFromMutable($datetime) {}

    /**
     * @param \Pchp\Library\DateTime\DateTimeInterface $datetime
     * @return \Pchp\Library\DateTime\DateTimeImmutable
     */
    public static function createFromInterface($datetime) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray
     */
    public static function getLastErrors($ctx) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $array
     * @return \Pchp\Library\DateTime\DateTimeImmutable
     */
    public static function __set_state($ctx, $array) {}

    /**
     * @param int $year
     * @param int $month
     * @param int $day
     * @return \Pchp\Library\DateTime\DateTimeImmutable
     */
    public function setDate($year, $month, $day) {}

    /**
     * @param int $year
     * @param int $week
     * @param int $day
     * @return \Pchp\Library\DateTime\DateTimeImmutable
     */
    public function setISODate($year, $week, $day = null) {}

    /**
     * @param int $hour
     * @param int $minute
     * @param int $second
     * @param int $microsecond
     * @return \Pchp\Library\DateTime\DateTimeImmutable
     */
    public function setTime($hour, $minute, $second = null, $microsecond = null) {}

    /**
     * @param \Pchp\Library\DateTime\DateTimeZone $timezone
     * @return \Pchp\Library\DateTime\DateTimeImmutable
     */
    public function setTimezone($timezone) {}

    /**
     * Returns the difference between two DateTime objects
     * @param \Pchp\Library\DateTime\DateTimeInterface $datetime2
     * @param bool $absolute
     * @return \Pchp\Library\DateTime\DateInterval
     */
    public function diff($datetime2, $absolute = null) {}

    /**
     * Compares the current instance with another object using default comparer.
     * @param \Pchp\Core\PhpValue $obj Object to compare with.
     * @return int Negative, Positive or Zero.
     */
    public function Compare($obj) {}

    /**
     * Returns the object clone.
     * @return \System\Object
     */
    public function Clone() {}

}
