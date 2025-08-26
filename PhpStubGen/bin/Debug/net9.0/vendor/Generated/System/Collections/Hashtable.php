<?php
declare(strict_types=1);

namespace System\Collections;

/**
 * Stub generated from .NET type System.Collections.Hashtable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Hashtable implements \System\Collections\IDictionary, \System\Runtime\Serialization\ISerializable, \System\Runtime\Serialization\IDeserializationCallback, \System\ICloneable
{
    /**
     * @var bool
     */
    public $IsReadOnly;

    /**
     * @var bool
     */
    public $IsFixedSize;

    /**
     * @var bool
     */
    public $IsSynchronized;

    /**
     * @var \System\Collections\ICollection
     */
    public $Keys;

    /**
     * @var \System\Collections\ICollection
     */
    public $Values;

    /**
     * @var \System\Object
     */
    public $SyncRoot;

    /**
     * @var int
     */
    public $Count;

    /**
     * @param \System\Object $key
     * @param \System\Object $value
     * @return void
     */
    public function Add($key, $value) {}

    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @return \System\Object
     */
    public function Clone() {}

    /**
     * @param \System\Object $key
     * @return bool
     */
    public function Contains($key) {}

    /**
     * @param \System\Object $key
     * @return bool
     */
    public function ContainsKey($key) {}

    /**
     * @param \System\Object $value
     * @return bool
     */
    public function ContainsValue($value) {}

    /**
     * @param \System\Array $array
     * @param int $arrayIndex
     * @return void
     */
    public function CopyTo($array, $arrayIndex) {}

    /**
     * @return \System\Collections\IDictionaryEnumerator
     */
    public function GetEnumerator() {}

    /**
     * @param \System\Object $key
     * @return void
     */
    public function Remove($key) {}

    /**
     * @param \System\Collections\Hashtable $table
     * @return \System\Collections\Hashtable
     */
    public static function Synchronized($table) {}

    /**
     * @param \System\Runtime\Serialization\SerializationInfo $info
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @return void
     */
    public function GetObjectData($info, $context) {}

    /**
     * @param \System\Object $sender
     * @return void
     */
    public function OnDeserialization($sender) {}

    /**
     * @param \System\Object $key
     * @return \System\Object
     */
    public function get_Item($key) {}

    /**
     * @param \System\Object $key
     * @param \System\Object $value
     * @return void
     */
    public function set_Item($key, $value) {}

    /**
     * @return \System\Collections\ICollection
     */
    public function get_Keys() {}

    /**
     * @return \System\Collections\ICollection
     */
    public function get_Values() {}

    /**
     * @return bool
     */
    public function get_IsReadOnly() {}

    /**
     * @return bool
     */
    public function get_IsFixedSize() {}

}
