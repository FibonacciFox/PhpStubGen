<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpHashtable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The hashtable storing entries with  and  keys in a manner of PHP.
 */
class PhpHashtable implements \System\Collections\IList, \System\Collections\IDictionary
{
    /**
     * @var int
     * Retrieves the number of items in this instance.
     */
    public $Count;

    /**
     * @var bool
     * This property is always false.
     */
    public $IsSynchronized;

    /**
     * @var \System\Object
     * This property always refers to this instance.
     */
    public $SyncRoot;

    /**
     * @var bool
     * This property is always false.
     */
    public $IsFixedSize;

    /**
     * @var bool
     * This property is always false.
     */
    public $IsReadOnly;

    /**
     * @method void CopyTo(array $array, int $arrayIndex)
     * @method void Add(\System\Object $key, \System\Object $value)
     * @method void Add(string $key, int $value)
     * @method void Add(string $key, string $value)
     * @method void Add(string $key, \Pchp\Core\PhpArray $value)
     * @method void Add(string $key, bool $value)
     * @method void Add(int $key, int $value)
     * @method void Add(int $key, float $value)
     * @method void Add(int $key, string $value)
     * @method void Add(int $key, \Pchp\Core\PhpArray $value)
     * @method void Add(int $key, \Pchp\Core\PhpValue $value)
     * @method int Add(string $value)
     * @method int Add(\Pchp\Core\PhpValue $value)
     * @method void Add(\Pchp\Core\IntStringKey $key, \Pchp\Core\PhpValue $value)
     * @method void Add(int $key, \Pchp\Core\PhpValue $value)
     * @method void Add(string $key, \Pchp\Core\PhpValue $value)
     * @method bool Remove(\Pchp\Core\IntStringKey $key)
     * @method bool ContainsKey(string $key)
     * @method bool ContainsKey(int $key)
     * @method void AddRange(array $enumeration)
     * @method void Prepend(int $key, \Pchp\Core\PhpValue $value)
     * @method void Prepend(\Pchp\Core\IntStringKey $key, \Pchp\Core\PhpValue $value)
     */
    /**
     * Get fast enumerator structure to be used internally.
     * @return \Pchp\Core\OrderedDictionary\FastEnumerator
     */
    public function GetFastEnumerator() {}

    /**
     * Copies the  or a portion of it to a one-dimensional array.
     * @param \System\Array $array The one-dimensional array.
     * @param int $index The zero-based index in array at which copying begins.
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * Removes all elements from this instance.
     * @return void
     */
    public function Clear() {}

    /**
     * Determines whether an element with the specified key is in this instance.
     * @param \System\Object $key The key.
     * @return bool Whether an element with the  key is in the table.
     */
    public function Contains($key) {}

    /**
     * Adds an entry into the table at its logical end. The key is generated automatically.
     * @param \System\Object $value The value to be added.
     * @return int
     */
    public function Add($value) {}

    /**
     * Removes an entry having the specified key.
     * @param \System\Object $key The key.
     * @return void
     */
    public function Remove($key) {}

    /**
     * @param \Pchp\Core\IntStringKey $key
     * @return bool
     */
    public function ContainsKey($key) {}

    /**
     * Adds range of values at the end of the hashtable.
     * @param \System\Collections\IEnumerable $enumeration The value enumeration.Cannot be null.
     * @return void
     */
    public function AddRange($enumeration) {}

    /**
     * Adds an entry into the table at its logical beginning.
     * @param string $key The key.
     * @param \Pchp\Core\PhpValue $value The value.
     * @return void
     */
    public function Prepend($key, $value) {}

    /**
     * Creates a shallow copy of the hashtable.
     * @return \System\Object A copy of the hashtable.
     */
    public function Clone() {}

    /**
     * Adds items of this instance to a specified instance resetting integer keys.
     * @param \Pchp\Core\PhpHashtable $dst Destination table.
     * @param bool $deepCopy Whether to make deep copies of added items.
     * @return void
     */
    public function AddTo($dst, $deepCopy) {}

    /**
     * Copy values of this array into single dimensional array.
     * @param array $dst
     * @param int $offset
     * @return void
     */
    public function CopyValuesTo($dst, $offset) {}

    /**
     * Copies values to a new array.
     * @return array
     */
    public function GetValues() {}

    /**
     * @param array $hashtables
     * @param array $comparers
     * @return void
     */
    public static function Sort($hashtables, $comparers) {}

    /**
     * Reverses order of entries in this instance.
     * @return void
     */
    public function Reverse() {}

    /**
     * Shuffles order of elements in the hashtable at random.
     * @param \System\Random $generator
     * @return void
     */
    public function Shuffle($generator) {}

    /**
     * Unites an  with this instance.
     * @param \Pchp\Core\PhpHashtable $array An  of items to be united with this instance.
     * @return \Pchp\Core\PhpHashtable Reference to this instance.
     */
    public function Unite($array) {}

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
     * @param int $index
     * @return \System\Object
     */
    public function get_Item($index) {}

    /**
     * @param int $index
     * @param \System\Object $value
     * @return void
     */
    public function set_Item($index, $value) {}

    /**
     * @return bool
     */
    public function get_IsReadOnly() {}

    /**
     * @return bool
     */
    public function get_IsFixedSize() {}

    /**
     * @param \System\Object $value
     * @return int
     */
    public function IndexOf($value) {}

    /**
     * @param int $index
     * @param \System\Object $value
     * @return void
     */
    public function Insert($index, $value) {}

    /**
     * @param int $index
     * @return void
     */
    public function RemoveAt($index) {}

    /**
     * @return \System\Collections\ICollection
     */
    public function get_Keys() {}

    /**
     * @return \System\Collections\ICollection
     */
    public function get_Values() {}

    /**
     * @return \System\Collections\IDictionaryEnumerator
     */
    public function GetEnumerator() {}

}
