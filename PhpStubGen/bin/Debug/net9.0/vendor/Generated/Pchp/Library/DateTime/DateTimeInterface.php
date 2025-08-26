<?php
declare(strict_types=1);

namespace Pchp\Library\DateTime;

/**
 * Stub generated from .NET type Pchp.Library.DateTime.DateTimeInterface
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * DateTimeInterface is meant so that both DateTime and DateTimeImmutable can be type hinted for.
 */
interface DateTimeInterface
{
    /**
     * Returns the difference between two DateTime objects
     * @param \Pchp\Library\DateTime\DateTimeInterface $datetime2
     * @param bool $absolute
     * @return \Pchp\Library\DateTime\DateInterval
     */
    public function diff($datetime2, $absolute = null);

    /**
     * Returns date formatted according to given format.
     * @param string $format
     * @return string
     */
    public function format($format);

    /**
     * Returns the timezone offset.
     * @return int
     */
    public function getOffset();

    /**
     * Gets the Unix timestamp.
     * @return int
     */
    public function getTimestamp();

    /**
     * Return time zone relative to given DateTime.
     * @return \Pchp\Library\DateTime\DateTimeZone
     */
    public function getTimezone();

    /**
     * The __wakeup handler.
     * @return void
     */
    public function __wakeup();

}
