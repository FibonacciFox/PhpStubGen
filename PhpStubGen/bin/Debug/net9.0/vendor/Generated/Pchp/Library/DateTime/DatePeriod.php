<?php
declare(strict_types=1);

namespace Pchp\Library\DateTime;

/**
 * Stub generated from .NET type Pchp.Library.DateTime.DatePeriod
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A date period allows iteration over a set of dates and times, recurring at regular intervals, over a given period.
 */
class DatePeriod implements \Traversable
{
    /**
     * @var int
     */
    public $recurrences;

    /**
     * @var bool
     */
    public $include_start_date;

    /**
     * @var \Pchp\Library\DateTime\DateTimeInterface
     */
    public $start;

    /**
     * @var \Pchp\Library\DateTime\DateTimeInterface
     */
    public $end;

    /**
     * @var \Pchp\Library\DateTime\DateInterval
     */
    public $interval;

    /**
     * @method void __construct(\Pchp\Library\DateTime\DateTimeInterface $start, \Pchp\Library\DateTime\DateInterval $interval, \Pchp\Library\DateTime\DateTimeInterface $end, int $options)
     */
    /**
     * @return \Pchp\Library\DateTime\DateInterval
     */
    public function getDateInterval() {}

    /**
     * @return \Pchp\Library\DateTime\DateTimeInterface
     */
    public function getEndDate() {}

    /**
     * @return int
     */
    public function getRecurrences() {}

    /**
     * @return \Pchp\Library\DateTime\DateTimeInterface
     */
    public function getStartDate() {}

    /**
     * @param \Pchp\Library\DateTime\DateTimeInterface $start
     * @param \Pchp\Library\DateTime\DateInterval $interval
     * @param int $recurrences
     * @param int $options
     * @return void
     */
    public function __construct($start, $interval, $recurrences, $options = null) {}

}
