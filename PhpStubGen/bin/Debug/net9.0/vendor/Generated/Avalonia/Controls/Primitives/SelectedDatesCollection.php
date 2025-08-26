<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.SelectedDatesCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SelectedDatesCollection
{
    /**
     * Adds all the dates in the specified range, which includes the first and last dates, to the collection.
     * @param \System\DateTime $start The first date to add to the collection.
     * @param \System\DateTime $end The last date to add to the collection.
     * @return void
     */
    public function AddRange($start, $end) {}

    /**
     * @param int $oldIndex
     * @param int $newIndex
     * @return void
     */
    public function Move($oldIndex, $newIndex) {}

    /**
     * @param \System\DateTime $item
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
     * @param \System\DateTime $item
     * @return bool
     */
    public function Contains($item) {}

    /**
     * @return \System\Collections\Generic\IEnumerator
     */
    public function GetEnumerator() {}

    /**
     * @param \System\DateTime $item
     * @return int
     */
    public function IndexOf($item) {}

    /**
     * @param int $index
     * @param \System\DateTime $item
     * @return void
     */
    public function Insert($index, $item) {}

    /**
     * @param \System\DateTime $item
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
