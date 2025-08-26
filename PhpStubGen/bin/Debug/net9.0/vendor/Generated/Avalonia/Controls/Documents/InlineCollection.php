<?php
declare(strict_types=1);

namespace Avalonia\Controls\Documents;

/**
 * Stub generated from .NET type Avalonia.Controls.Documents.InlineCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A collection of s.
 */
class InlineCollection
{
    /**
     * @var string
     * Gets or adds the text held by the inlines collection.  Can be null for complex content.
     */
    public $Text;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when an inline in the collection changes.
     * Use: $hook = $this->Invalidated->add(callable $callback);
     */
    public $Invalidated;

    /**
     * @method void Add(string $text)
     * @method void Add(\Avalonia\Controls\Control $control)
     */
    /**
     * @param \Avalonia\Controls\Documents\Inline $inline
     * @return void
     */
    public function Add($inline) {}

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
     * @param \Avalonia\Controls\Documents\Inline $item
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
     * @param \Avalonia\Controls\Documents\Inline $item
     * @return int
     */
    public function IndexOf($item) {}

    /**
     * @param int $index
     * @param \Avalonia\Controls\Documents\Inline $item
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
     * @param \Avalonia\Controls\Documents\Inline $item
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
