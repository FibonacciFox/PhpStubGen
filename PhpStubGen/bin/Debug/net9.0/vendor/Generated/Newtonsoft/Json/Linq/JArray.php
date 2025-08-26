<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Linq;

/**
 * Stub generated from .NET type Newtonsoft.Json.Linq.JArray
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a JSON array.
 */
class JArray extends \Newtonsoft\Json\Linq\JContainer
{
    /**
     * @var \Newtonsoft\Json\Linq\JTokenType
     * Gets the node type for this .
     */
    public $Type;

    /**
     * @var bool
     * Gets a value indicating whether the  is read-only.
     */
    public $IsReadOnly;

    /**
     * @method \Newtonsoft\Json\Linq\JArray Load(\Newtonsoft\Json\JsonReader $reader, \Newtonsoft\Json\Linq\JsonLoadSettings $settings)
     * @method \Newtonsoft\Json\Linq\JArray Parse(string $json, \Newtonsoft\Json\Linq\JsonLoadSettings $settings)
     * @method \Newtonsoft\Json\Linq\JArray FromObject(\System\Object $o, \Newtonsoft\Json\JsonSerializer $jsonSerializer)
     */
    /**
     * Writes this token to a  asynchronously.
     * @param \Newtonsoft\Json\JsonWriter $writer A  into which this method will write.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests.
     * @param array $converters A collection of  which will be used when writing the token.
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous write operation.
     */
    public function WriteToAsync($writer, $cancellationToken, $converters) {}

    /**
     * Loads an  from a .
     * @param \Newtonsoft\Json\JsonReader $reader A  that will be read for the content of the .
     * @return \Newtonsoft\Json\Linq\JArray A  that contains the JSON that was read from the specified .
     */
    public static function Load($reader) {}

    /**
     * Load a  from a string that contains JSON.
     * @param string $json A  that contains JSON.
     * @return \Newtonsoft\Json\Linq\JArray A  populated from the string that contains JSON.
     */
    public static function Parse($json) {}

    /**
     * Creates a  from an object.
     * @param \System\Object $o The object that will be used to create .
     * @return \Newtonsoft\Json\Linq\JArray A  with the values of the specified object.
     */
    public static function FromObject($o) {}

    /**
     * Writes this token to a .
     * @param \Newtonsoft\Json\JsonWriter $writer A  into which this method will write.
     * @param array $converters A collection of  which will be used when writing the token.
     * @return void
     */
    public function WriteTo($writer, $converters) {}

    /**
     * Determines the index of a specific item in the .
     * @param \Newtonsoft\Json\Linq\JToken $item The object to locate in the .
     * @return int The index of  if found in the list; otherwise, -1.
     */
    public function IndexOf($item) {}

    /**
     * Inserts an item to the  at the specified index.
     * @param int $index The zero-based index at which  should be inserted.
     * @param \Newtonsoft\Json\Linq\JToken $item The object to insert into the .
     * @return void
     */
    public function Insert($index, $item) {}

    /**
     * Removes the  item at the specified index.
     * @param int $index The zero-based index of the item to remove.
     * @return void
     */
    public function RemoveAt($index) {}

    /**
     * Adds an item to the .
     * @param \Newtonsoft\Json\Linq\JToken $item The object to add to the .
     * @return void
     */
    public function Add($item) {}

    /**
     * Removes all items from the .
     * @return void
     */
    public function Clear() {}

    /**
     * Determines whether the  contains a specific value.
     * @param \Newtonsoft\Json\Linq\JToken $item The object to locate in the .
     * @return bool true if  is found in the ; otherwise, false.
     */
    public function Contains($item) {}

    /**
     * Copies the elements of the  to an array, starting at a particular array index.
     * @param array $array The array.
     * @param int $arrayIndex Index of the array.
     * @return void
     */
    public function CopyTo($array, $arrayIndex) {}

    /**
     * Removes the first occurrence of a specific object from the .
     * @param \Newtonsoft\Json\Linq\JToken $item The object to remove from the .
     * @return bool true if  was successfully removed from the ; otherwise, false. This method also returns false if  is not found in the original .
     */
    public function Remove($item) {}

}
