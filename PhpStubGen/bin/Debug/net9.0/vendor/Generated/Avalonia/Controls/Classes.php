<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Classes
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Holds a collection of style classes for an .
 */
class Classes implements \Avalonia\Controls\IPseudoClasses
{
    /**
     * Parses a classes string.
     * @param string $s The string.
     * @return \Avalonia\Controls\Classes The .
     */
    public static function Parse($s) {}

    /**
     * Adds a style class to the collection.
     * @param string $name The class name.
     * @return void
     */
    public function Add($name) {}

    /**
     * Removes all non-pseudoclasses from the collection.
     * @return void
     */
    public function Clear() {}

    /**
     * Inserts a style class into the collection.
     * @param int $index The index to insert the class at.
     * @param string $name The class name.
     * @return void
     */
    public function Insert($index, $name) {}

    /**
     * Removes a style class from the collection.
     * @param string $name The class name.
     * @return bool
     */
    public function Remove($name) {}

    /**
     * Removes a style class from the collection.
     * @param int $index The index of the class in the collection.
     * @return void
     */
    public function RemoveAt($index) {}

    /**
     * Removes style classes from the collection.
     * @param int $index The first index to remove.
     * @param int $count The number of items to remove.
     * @return void
     */
    public function RemoveRange($index, $count) {}

    /**
     * Adds a or removes a  style class to/from the collection.
     * @param string $name The class names.
     * @param bool $value If true adds the class, if false, removes it.
     * @return void
     */
    public function Set($name, $value) {}

    /**
     * Returns whether a pseudoclass is present in the collection.
     * @param string $name The pseudoclass name.
     * @return bool Whether the pseudoclass is present.
     */
    public function Contains($name) {}

    /**
     * @param iterable $items
     * @return void
     */
    public function AddRange($items) {}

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
     * @param string $item
     * @return int
     */
    public function IndexOf($item) {}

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
     * @param iterable $items
     * @return void
     */
    public function RemoveAll($items) {}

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
