<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.OrderedDictionary
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implementation of dictionary that keeps order of contained items.
 */
class OrderedDictionary
{
    /**
     * @var int
     * Number of items in the dictionary.
     */
    public $Count;

    /**
     * @var bool
     * Gets value indicating the array was created in such sequence of operations so it only contains numeric keys (0..Count] in ascending order.
     */
    public $IsPacked;

    /**
     * @var bool
     * Gets value indicating the object is being shared.
     */
    public $IsShared;

    /**
     * @method void CopyTo(array $array, int $arrayIndex)
     */
    /**
     * @param \Pchp\Core\IntStringKey $key
     * @return \Pchp\Core\PhpValue
     */
    public function GetValueOrNull($key) {}

    /**
     * Gets value indicating the item with given  is in the collection.
     * @param \Pchp\Core\IntStringKey $key Key to be checked.
     * @return bool true iff an item with the key exists.
     */
    public function ContainsKey($key) {}

    /**
     * Assigns value using PHP's assign operator.
     * @param \Pchp\Core\IntStringKey $key Key.
     * @param \Pchp\Core\PhpValue $value Non-aliased value to be assigned.
     * @return void
     */
    public function AssignValue($key, $value) {}

    /**
     * Adds value to the end of collection with newly assigned numeric key.
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function Add($value) {}

    /**
     * Remove item with given key.
     * @param \Pchp\Core\IntStringKey $key
     * @return bool true if the item was found and removed, otherwise false.
     */
    public function Remove($key) {}

    /**
     * Prepends an item.
     * @param \Pchp\Core\IntStringKey $key
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function AddFirst($key, $value) {}

    /**
     * Clears the data.
     * @return void
     */
    public function Clear() {}

    /**
     * @param array $array
     * @param int $arrayIndex
     * @return void
     */
    public function CopyTo($array, $arrayIndex) {}

    /**
     * Shiffles order of the items randomly.
     * @param \System\Random $generator
     * @return void
     */
    public function Shuffle($generator) {}

    /**
     * Reverses order of the items.
     * @return void
     */
    public function Reverse() {}

    /**
     * @param int $count
     * @param array $hashtables
     * @param array $comparers
     * @return void
     */
    public static function Sort($count, $hashtables, $comparers) {}

    /**
     * Sets all keys to increasing integers according to their respective order in the list.
     * @return void
     */
    public function ReindexAll() {}

    /**
     * Sets all keys to increasing integers according to their respective order in the list.
     * @param int $startIndex An index from which to start indexing.
     * @return void
     */
    public function ReindexIntegers($startIndex) {}

    /**
     * Gets enumerator object as a value type. Used implicitly by C#'s `foreach` construct.
     * @return \Pchp\Core\OrderedDictionary\FastEnumerator
     */
    public function GetEnumerator() {}

}
