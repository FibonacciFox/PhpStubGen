<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.CalendarBlackoutDatesCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class CalendarBlackoutDatesCollection
{
    /**
     * @method bool Contains(\System\DateTime $start, \System\DateTime $end)
     */
    /**
     * Adds all dates before  to the collection.
     * @return void
     */
    public function AddDatesInPast() {}

    /**
     * Returns a value that represents whether this collection contains the specified date.
     * @param \System\DateTime $date The date to search for.
     * @return bool True if the collection contains the specified date; otherwise, false.
     */
    public function Contains($date) {}

    /**
     * Returns a value that represents whether this collection contains any date in the specified range.
     * @param \Avalonia\Controls\CalendarDateRange $range The range of dates to search for.
     * @return bool True if any date in the range is contained in the collection; otherwise, false.
     */
    public function ContainsAny($range) {}

    /**
     * @param int $oldIndex
     * @param int $newIndex
     * @return void
     */
    public function Move($oldIndex, $newIndex) {}

    /**
     * @param \Avalonia\Controls\CalendarDateRange $item
     * @return void
     */
    public function Add($item) {}

    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @param array $array
     * @param int $index
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * @return \System\Collections\Generic\IEnumerator
     */
    public function GetEnumerator() {}

    /**
     * @param \Avalonia\Controls\CalendarDateRange $item
     * @return int
     */
    public function IndexOf($item) {}

    /**
     * @param int $index
     * @param \Avalonia\Controls\CalendarDateRange $item
     * @return void
     */
    public function Insert($index, $item) {}

    /**
     * @param \Avalonia\Controls\CalendarDateRange $item
     * @return bool
     */
    public function Remove($item) {}

    /**
     * @param int $index
     * @return void
     */
    public function RemoveAt($index) {}

    /**
     * @return \System\Type
     */
    public function GetType() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
