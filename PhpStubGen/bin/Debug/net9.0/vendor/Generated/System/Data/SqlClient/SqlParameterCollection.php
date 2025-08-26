<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlParameterCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a collection of parameters associated with a  and their respective mappings to columns in a . This class cannot be inherited.
 */
class SqlParameterCollection extends \System\Data\Common\DbParameterCollection
{
    /**
     * @var int
     * Returns an Integer that contains the number of elements in the . Read-only.
     */
    public $Count;

    /**
     * @var bool
     * Gets a value that indicates whether the  has a fixed size.
     */
    public $IsFixedSize;

    /**
     * @var bool
     * Gets a value that indicates whether the  is read-only.
     */
    public $IsReadOnly;

    /**
     * @var \System\Object
     * Gets an object that can be used to synchronize access to the .
     */
    public $SyncRoot;

    /**
     * @method int Add(\System\Object $value)
     * @method \System\Data\SqlClient\SqlParameter Add(string $parameterName, \System\Data\SqlDbType $sqlDbType)
     * @method \System\Data\SqlClient\SqlParameter Add(string $parameterName, \System\Data\SqlDbType $sqlDbType, int $size)
     * @method \System\Data\SqlClient\SqlParameter Add(string $parameterName, \System\Data\SqlDbType $sqlDbType, int $size, string $sourceColumn)
     * @method void AddRange(array $values)
     * @method bool Contains(\System\Object $value)
     * @method bool Contains(string $value)
     * @method void CopyTo(array $array, int $index)
     * @method int IndexOf(\System\Object $value)
     * @method int IndexOf(string $parameterName)
     * @method void Insert(int $index, \System\Object $value)
     * @method void Remove(\System\Object $value)
     * @method void RemoveAt(string $parameterName)
     */
    /**
     * Adds the specified  object to the .
     * @param \System\Data\SqlClient\SqlParameter $value The  to add to the collection.
     * @return \System\Data\SqlClient\SqlParameter A new  object.
     */
    public function Add($value) {}

    /**
     * Adds an array of values to the end of the .
     * @param \System\Array $values The  values to add.
     * @return void
     */
    public function AddRange($values) {}

    /**
     * Adds a value to the end of the .
     * @param string $parameterName The name of the parameter.
     * @param \System\Object $value The value to be added. Use  instead of null, to indicate a null value.
     * @return \System\Data\SqlClient\SqlParameter A  object.
     */
    public function AddWithValue($parameterName, $value) {}

    /**
     * Removes all the  objects from the .
     * @return void
     */
    public function Clear() {}

    /**
     * Determines whether the specified  is in this .
     * @param \System\Data\SqlClient\SqlParameter $value The  value.
     * @return bool if the  contains the value; otherwise, .
     */
    public function Contains($value) {}

    /**
     * Copies all the elements of the current  to the specified one-dimensional  starting at the specified destination  index.
     * @param \System\Array $array The one-dimensional  that is the destination of the elements copied from the current .
     * @param int $index A 32-bit integer that represents the index in the  at which copying starts.
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * Returns an enumerator that iterates through the .
     * @return \System\Collections\IEnumerator An  for the .
     */
    public function GetEnumerator() {}

    /**
     * Gets the location of the specified  within the collection.
     * @param \System\Data\SqlClient\SqlParameter $value The  to find.
     * @return int The zero-based location of the specified  that is a  within the collection. Returns -1 when the object does not exist in the .
     */
    public function IndexOf($value) {}

    /**
     * Inserts a  object into the  at the specified index.
     * @param int $index The zero-based index at which value should be inserted.
     * @param \System\Data\SqlClient\SqlParameter $value A  object to be inserted in the .
     * @return void
     */
    public function Insert($index, $value) {}

    /**
     * Removes the specified  from the collection.
     * @param \System\Data\SqlClient\SqlParameter $value A  object to remove from the collection.
     * @return void
     */
    public function Remove($value) {}

    /**
     * Removes the  from the  at the specified index.
     * @param int $index The zero-based index of the  object to remove.
     * @return void
     */
    public function RemoveAt($index) {}

}
