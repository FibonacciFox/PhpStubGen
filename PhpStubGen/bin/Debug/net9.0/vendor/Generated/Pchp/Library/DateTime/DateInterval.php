<?php
declare(strict_types=1);

namespace Pchp\Library\DateTime;

/**
 * Stub generated from .NET type Pchp.Library.DateTime.DateInterval
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a date interval. A date interval stores either a fixed amount of time(in years, months, days, hours etc) or a relative time string in the format that DateTime's constructor supports.
 */
class DateInterval
{
    /**
     * @var int
     */
    public $d;

    /**
     * @var int
     */
    public $h;

    /**
     * @var int
     */
    public $i;

    /**
     * @var int
     */
    public $s;

    /**
     * @var float
     */
    public $f;

    /**
     * @var \Pchp\Core\PhpValue
     * Exposed interface to access the total number of days, see
     */
    public $days;

    /**
     * @param string $interval_spec
     * @return void
     */
    public function __construct($interval_spec) {}

    /**
     * @param string $time
     * @return \Pchp\Library\DateTime\DateInterval
     */
    public static function createFromDateString($time) {}

    /**
     * @param string $format
     * @return string
     */
    public function format($format) {}

}
