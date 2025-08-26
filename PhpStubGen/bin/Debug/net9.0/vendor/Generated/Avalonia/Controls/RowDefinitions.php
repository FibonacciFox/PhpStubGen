<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.RowDefinitions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A collection of s.
 */
class RowDefinitions
{
    /**
     * @return string
     */
    public function ToString() {}

    /**
     * Parses a string representation of row definitions collection.
     * @param string $s The row definitions string.
     * @return \Avalonia\Controls\RowDefinitions The .
     */
    public static function Parse($s) {}

    /**
     * @param \Avalonia\Controls\RowDefinition $item
     * @return void
     */
    public function Add($item) {}

    /**
     * @param iterable $items
     * @return void
     */
    public function AddRange($items) {}

    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @param \Avalonia\Controls\RowDefinition $item
     * @return bool
     */
    public function Contains($item) {}

    /**
     * @param array $array
     * @param int $arrayIndex
     * @return void
     */
    public function CopyTo($array, $arrayIndex) {}

    /**
     * @return \Avalonia\Collections\AvaloniaList
     */
    public function GetEnumerator() {}

    /**
     * @param int $index
     * @param int $count
     * @return iterable
     */
    public function GetRange($index, $count) {}

    /**
     * @param \Avalonia\Controls\RowDefinition $item
     * @return int
     */
    public function IndexOf($item) {}

    /**
     * @param int $index
     * @param \Avalonia\Controls\RowDefinition $item
     * @return void
     */
    public function Insert($index, $item) {}

    /**
     * @param int $index
     * @param iterable $items
     * @return void
     */
    public function InsertRange($index, $items) {}

    /**
     * @param int $oldIndex
     * @param int $newIndex
     * @return void
     */
    public function Move($oldIndex, $newIndex) {}

    /**
     * @param int $oldIndex
     * @param int $count
     * @param int $newIndex
     * @return void
     */
    public function MoveRange($oldIndex, $count, $newIndex) {}

    /**
     * @param int $capacity
     * @return void
     */
    public function EnsureCapacity($capacity) {}

    /**
     * @param \Avalonia\Controls\RowDefinition $item
     * @return bool
     */
    public function Remove($item) {}

    /**
     * @param iterable $items
     * @return void
     */
    public function RemoveAll($items) {}

    /**
     * @param int $index
     * @return void
     */
    public function RemoveAt($index) {}

    /**
     * @param int $index
     * @param int $count
     * @return void
     */
    public function RemoveRange($index, $count) {}

    /**
     * @return \System\Type
     */
    public function GetType() {}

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
