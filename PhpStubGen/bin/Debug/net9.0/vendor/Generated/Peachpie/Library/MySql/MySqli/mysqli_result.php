<?php
declare(strict_types=1);

namespace Peachpie\Library\MySql\MySqli;

/**
 * Stub generated from .NET type Peachpie.Library.MySql.MySqli.mysqli_result
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the result set obtained from a query against the database.
 */
class mysqli_result implements \Iterator
{
    /**
     * @var int
     * Get current field offset of a result pointer.
     */
    public $current_field;

    /**
     * @var int
     * Get the number of fields in a result.
     */
    public $field_count;

    /**
     * @var int
     * Gets the number of rows in a result.
     */
    public $num_rows;

    /**
     * Adjusts the result pointer to an arbitrary row in the result.
     * @param int $offset
     * @return bool
     */
    public function data_seek($offset) {}

    /**
     * Fetch a result row as an associative, a numeric array, or both.
     * @param int $resulttype
     * @return \Pchp\Core\PhpArray
     */
    public function fetch_array($resulttype = null) {}

    /**
     * Fetch a result row as an associative array.
     * @return \Pchp\Core\PhpArray
     */
    public function fetch_assoc() {}

    /**
     * Fetch single scalar value from the result set.
     * @param int $column
     * @return \Pchp\Core\PhpValue
     */
    public function fetch_column($column = null) {}

    /**
     * Fetch meta-data for a single field.
     * @param int $fieldnr
     * @return \stdClass
     */
    public function fetch_field_direct($fieldnr) {}

    /**
     * Returns the next field in the result set.
     * @return \stdClass
     */
    public function fetch_field() {}

    /**
     * Returns an array of objects representing the fields in a result set.
     * @return \Pchp\Core\PhpArray
     */
    public function fetch_fields() {}

    /**
     * Returns the current row of a result set as an object.
     * @param string $class_name
     * @param \Pchp\Core\PhpArray $class_params
     * @return \System\Object
     */
    public function fetch_object($class_name = null, $class_params = null) {}

    /**
     * Get a result row as an enumerated array.
     * @return \Pchp\Core\PhpArray
     */
    public function fetch_row() {}

    /**
     * Set result pointer to a specified field offset.
     * @param int $fieldnr
     * @return bool
     */
    public function field_seek($fieldnr) {}

    /**
     * Alias to .
     * @return void
     */
    public function free() {}

    /**
     * Alias to .
     * @return void
     */
    public function free_result() {}

    /**
     * Frees the memory associated with a result.
     * @return void
     */
    public function close() {}

    /**
     * Rewinds the iterator to the first element.
     * @return void
     */
    public function rewind() {}

    /**
     * Moves forward to next element.
     * @return void
     */
    public function next() {}

    /**
     * Checks if there is a current element after calls to  or .
     * @return bool bool.
     */
    public function valid() {}

    /**
     * Returns the key of the current element.
     * @return \Pchp\Core\PhpValue
     */
    public function key() {}

    /**
     * Returns the current element (value).
     * @return \Pchp\Core\PhpValue
     */
    public function current() {}

}
