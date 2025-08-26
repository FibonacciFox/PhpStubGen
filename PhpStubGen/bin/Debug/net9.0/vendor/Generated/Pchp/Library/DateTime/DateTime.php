<?php
declare(strict_types=1);

namespace Pchp\Library\DateTime;

/**
 * Stub generated from .NET type Pchp.Library.DateTime.DateTime
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Representation of date and time.
 */
class DateTime implements \Pchp\Library\DateTime\DateTimeInterface, \Pchp\Core\IPhpComparable, \Pchp\Core\IPhpCloneable
{
    /**
     * @var string
     * Allows to get or set local time in format "yyyy-MM-dd HH:mm:ss.ffff".
     */
    public $date;

    /**
     * @var int
     * Gets the timezone type.
     */
    public $timezone_type;

    /**
     * @var string
     * Gets the timezone identifier.
     */
    public $timezone;

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $datetime
     * @param \Pchp\Library\DateTime\DateTimeZone $timezone
     * @return void
     */
    public function __construct($ctx, $datetime = null, $timezone = null) {}

    /**
     * @return void
     */
    public function __wakeup() {}

    /**
     * Returns a new instance of a DateTime object.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpArray $array Initialization array ("date", "timezone_type", "timezone").
     * @return \Pchp\Library\DateTime\DateTime
     */
    public static function __set_state($ctx, $array) {}

    /**
     * Adds an amount of days, months, years, hours, minutes and seconds to a DateTime object.
     * @param \Pchp\Library\DateTime\DateInterval $interval
     * @return \Pchp\Library\DateTime\DateTime Returns the  object for method chaining or FALSE on failure.
     */
    public function add($interval) {}

    /**
     * Subtracts an amount of days, months, years, hours, minutes and seconds from a DateTime object.
     * @param \Pchp\Library\DateTime\DateInterval $interval
     * @return \Pchp\Library\DateTime\DateTime
     */
    public function sub($interval) {}

    /**
     * Returns the difference between two DateTime objects
     * @param \Pchp\Library\DateTime\DateTimeInterface $datetime2
     * @param bool $absolute
     * @return \Pchp\Library\DateTime\DateInterval
     */
    public function diff($datetime2, $absolute = null) {}

    /**
     * @param \Pchp\Library\DateTime\DateTimeZone $timezone
     * @return \Pchp\Library\DateTime\DateTime
     */
    public function setTimezone($timezone) {}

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
     * @return \Pchp\Library\DateTime\DateTimeZone
     */
    public function getTimezone() {}

    /**
     * Returns the warnings and errors
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray
     */
    public static function getLastErrors($ctx) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $modify
     * @return \Pchp\Library\DateTime\DateTime
     */
    public function modify($ctx, $modify) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $format
     * @param string $time
     * @param \Pchp\Library\DateTime\DateTimeZone $timezone
     * @return \Pchp\Library\DateTime\DateTime
     */
    public static function createFromFormat($ctx, $format, $time, $timezone = null) {}

    /**
     * Returns new DateTime object encapsulating the given DateTimeImmutable object.
     * @param \Pchp\Library\DateTime\DateTimeImmutable $datetime
     * @return \Pchp\Library\DateTime\DateTime
     */
    public static function createFromImmutable($datetime) {}

    /**
     * @param \Pchp\Library\DateTime\DateTimeInterface $datetime
     * @return \Pchp\Library\DateTime\DateTime
     */
    public static function createFromInterface($datetime) {}

    /**
     * @param int $year
     * @param int $month
     * @param int $day
     * @return \Pchp\Library\DateTime\DateTime
     */
    public function setDate($year, $month, $day) {}

    /**
     * @param int $year
     * @param int $week
     * @param int $day
     * @return \Pchp\Library\DateTime\DateTime
     */
    public function setISODate($year, $week, $day = null) {}

    /**
     * @param int $hour
     * @param int $minute
     * @param int $second
     * @param int $microsecond
     * @return \Pchp\Library\DateTime\DateTime
     */
    public function setTime($hour, $minute, $second = null, $microsecond = null) {}

    /**
     * @return int
     */
    public function getTimestamp() {}

    /**
     * Sets the date and time based on an Unix timestamp.
     * @param int $unixtimestamp
     * @return \Pchp\Library\DateTime\DateTime Returns the  object for method chaining.
     */
    public function setTimestamp($unixtimestamp) {}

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
