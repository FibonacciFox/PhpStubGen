<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.JsonPropertyCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A collection of  objects.
 */
class JsonPropertyCollection
{
    /**
     * Adds a  object.
     * @param \Newtonsoft\Json\Serialization\JsonProperty $property The property to add to the collection.
     * @return void
     */
    public function AddProperty($property) {}

    /**
     * Gets the closest matching  object. First attempts to get an exact case match of  and then a case insensitive match.
     * @param string $propertyName Name of the property.
     * @return \Newtonsoft\Json\Serialization\JsonProperty A matching property if found.
     */
    public function GetClosestMatchProperty($propertyName) {}

    /**
     * Gets a property by property name.
     * @param string $propertyName The name of the property to get.
     * @param \System\StringComparison $comparisonType Type property name string comparison.
     * @return \Newtonsoft\Json\Serialization\JsonProperty A matching property if found.
     */
    public function GetProperty($propertyName, $comparisonType) {}

    /**
     * @param string $key
     * @return bool
     */
    public function Contains($key) {}

    /**
     * @param string $key
     * @return bool
     */
    public function Remove($key) {}

    /**
     * @param \Newtonsoft\Json\Serialization\JsonProperty $item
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
     * @param \Newtonsoft\Json\Serialization\JsonProperty $item
     * @return int
     */
    public function IndexOf($item) {}

    /**
     * @param int $index
     * @param \Newtonsoft\Json\Serialization\JsonProperty $item
     * @return void
     */
    public function Insert($index, $item) {}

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
