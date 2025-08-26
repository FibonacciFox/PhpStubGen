<?php
declare(strict_types=1);

namespace System\Collections\Specialized;

/**
 * Stub generated from .NET type System.Collections.Specialized.NameObjectCollectionBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class NameObjectCollectionBase implements \System\Collections\ICollection, \System\Runtime\Serialization\ISerializable, \System\Runtime\Serialization\IDeserializationCallback
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @var \System\Collections\Specialized\NameObjectCollectionBase\KeysCollection
     */
    public $Keys;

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
     * @return \System\Collections\IEnumerator
     */
    public function GetEnumerator() {}

    /**
     * @param \System\Array $array
     * @param int $index
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * @return int
     */
    public function get_Count() {}

    /**
     * @return \System\Object
     */
    public function get_SyncRoot() {}

    /**
     * @return bool
     */
    public function get_IsSynchronized() {}

}
