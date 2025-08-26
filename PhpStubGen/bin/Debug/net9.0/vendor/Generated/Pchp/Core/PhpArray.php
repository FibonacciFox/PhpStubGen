<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpArray
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implements ordered keyed array of  with PHP semantics.
 */
class PhpArray extends \Pchp\Core\PhpHashtable implements \Pchp\Core\IPhpConvertible, \Pchp\Core\IPhpArray, \Pchp\Core\IPhpComparable, \Pchp\Core\IPhpEnumerable, \Pchp\Core\IPhpEnumerator
{
    /**
     * @var \Pchp\Core\PhpTypeCode
     */
    public $TypeCode;

    /**
     * @var \Pchp\Core\IPhpEnumerator
     * Intrinsic enumerator associated with the array. The enumerator points to the first item of the array immediately after the initialization if exists, otherwise it points to an invalid item and  is true.
     */
    public $IntrinsicEnumerator;

    /**
     * @method \Pchp\Core\PhpArray New(array $values)
     * @method \Pchp\Core\PhpArray New(\Pchp\Core\PhpValue $value)
     * @method \Pchp\Core\IPhpEnumerator GetForeachEnumerator(bool $aliasedValues, \System\RuntimeTypeHandle $caller)
     * @method \Pchp\Core\PhpValue GetItemValue(\Pchp\Core\PhpValue $index)
     * @method void SetItemValue(\Pchp\Core\PhpValue $index, \Pchp\Core\PhpValue $value)
     * @method void SetItemAlias(\Pchp\Core\PhpValue $index, \Pchp\Core\PhpAlias $alias)
     * @method void RemoveKey(\Pchp\Core\PhpValue $index)
     */
    /**
     * Fast creation of an empty array by referencing internal structure of empty singleton.
     * @return \Pchp\Core\PhpArray
     */
    public static function NewEmpty() {}

    /**
     * Creates an instance of  filled by given values.
     * @param array $values Values to be added to the new instance. Keys will correspond order of values in the array.
     * @return \Pchp\Core\PhpArray
     */
    public static function New($values) {}

    /**
     * Makes new array containing union of two arrays.
     * @param \Pchp\Core\PhpArray $x
     * @param \Pchp\Core\PhpArray $y
     * @return \Pchp\Core\PhpArray
     */
    public static function Union($x, $y) {}

    /**
     * Creates an instance of  filled by given entries.
     * @param array $keysValues Keys and values (alternating) or values only.
     * @return \Pchp\Core\PhpArray
     */
    public static function Keyed($keysValues) {}

    /**
     * Creates copy of this instance using shared underlaying hashtable.
     * @return \Pchp\Core\PhpArray
     */
    public function DeepCopy() {}

    /**
     * Makes clone of this array with deeply copied values.
     * @return \System\Object Cloned instance of .
     */
    public function Clone() {}

    /**
     * Adds a variable into the array while keeping duplicit keys in sub-arrays of indexed items.
     * @param string $name Key, respecting [subkey] notation.
     * @param string $value The value.
     * @return void
     */
    public function AddVariable($name, $value) {}

    /**
     * Gets value indicating the PHP variable is empty (empty array).
     * @return bool
     */
    public function IsEmpty() {}

    /**
     * Unsets the value. Releases reference and removes the value from the collection.
     * @param \Pchp\Core\IntStringKey $key
     * @return void
     */
    public function UnsetValue($key) {}

    /**
     * Creates  instance which runtime fields are copied from this array.
     * @return \stdClass Instance of . Cannot be null.
     */
    public function ToObject() {}

    /**
     * @return \Pchp\Core\PhpArray
     */
    public function ToArray() {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return int
     */
    public function Compare($value) {}

    /**
     * Compares this instance with another .
     * @param \Pchp\Core\PhpArray $array The array to be strictly compared.
     * @return bool Whether this instance strictly equals to .
     */
    public function StrictCompareEq($array) {}

    /**
     * Restarts intrinsic enumerator - moves it to the first item.
     * @return void
     */
    public function RestartIntrinsicEnumerator() {}

    /**
     * Creates an enumerator used in foreach statement.
     * @param bool $aliasedValues Whether the values returned by enumerator are assigned by reference.
     * @return \Pchp\Core\IPhpEnumerator The dictionary enumerator.
     */
    public function GetForeachEnumerator($aliasedValues) {}

    /**
     * @param \Pchp\Core\IntStringKey $key
     * @return \Pchp\Core\PhpValue
     */
    public function GetItemValue($key) {}

    /**
     * @param \Pchp\Core\IntStringKey $key
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function SetItemValue($key, $value) {}

    /**
     * @param \Pchp\Core\IntStringKey $key
     * @param \Pchp\Core\PhpAlias $alias
     * @return void
     */
    public function SetItemAlias($key, $alias) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function AddValue($value) {}

    /**
     * @param \Pchp\Core\IntStringKey $key
     * @return \Pchp\Core\PhpAlias
     */
    public function EnsureItemAlias($key) {}

    /**
     * @param \Pchp\Core\IntStringKey $key
     * @return \System\Object
     */
    public function EnsureItemObject($key) {}

    /**
     * @param \Pchp\Core\IntStringKey $key
     * @return \Pchp\Core\IPhpArray
     */
    public function EnsureItemArray($key) {}

    /**
     * @param \Pchp\Core\IntStringKey $key
     * @return void
     */
    public function RemoveKey($key) {}

    /**
     * Converts the object to .
     * @return float
     */
    public function ToDouble() {}

    /**
     * Converts the object to .
     * @return int
     */
    public function ToLong() {}

    /**
     * Converts the object to .
     * @return bool
     */
    public function ToBoolean() {}

    /**
     * Converts instance to its string representation according to PHP conversion algorithm.
     * @return string
     */
    public function ToString() {}

    /**
     * In case of a non class object, boxes value to an object.
     * @return \System\Object
     */
    public function ToClass() {}

    /**
     * @return int
     */
    public function get_Count() {}

    /**
     * Moves the enumerator to the last entry of the dictionary.
     * @return bool Whether the enumerator has been sucessfully moved to the last entry.
     */
    public function MoveLast() {}

    /**
     * Moves the enumerator to the first entry of the dictionary.
     * @return bool Whether the enumerator has been sucessfully moved to the first entry.
     */
    public function MoveFirst() {}

    /**
     * Moves the enumerator to the previous entry of the dictionary.
     * @return bool Whether the enumerator has been sucessfully moved to the previous entry.
     */
    public function MovePrevious() {}

    /**
     * @return bool
     */
    public function get_AtEnd() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function get_CurrentValue() {}

    /**
     * @return \Pchp\Core\PhpAlias
     */
    public function get_CurrentValueAliased() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function get_CurrentKey() {}

}
