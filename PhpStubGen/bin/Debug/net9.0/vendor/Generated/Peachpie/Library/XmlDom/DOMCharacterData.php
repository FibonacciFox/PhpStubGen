<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.DOMCharacterData
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents nodes with character data. No nodes directly correspond to this class, but other nodes do inherit from it.
 */
class DOMCharacterData extends \Peachpie\Library\XmlDom\DOMNode
{
    /**
     * @var string
     * Returns or sets the data of the node.
     */
    public $data;

    /**
     * @var int
     * Returns the length of the data in characters.
     */
    public $length;

    /**
     * Retrieves a substring of the full string from the specified range.
     * @param int $offset The position within the string to start retrieving.
     * @param int $count The number of characters to retrieve.
     * @return string The substring corresponding to the specified range or false.
     */
    public function substringData($offset, $count) {}

    /**
     * Appends the specified string to the end of the character data of the node.
     * @param string $arg The string to insert into the existing string.
     * @return void
     */
    public function appendData($arg) {}

    /**
     * Inserts the specified string at the specified character offset.
     * @param int $offset The position within the string to insert the supplied string data.
     * @param string $arg The string data that is to be inserted into the existing string.
     * @return void
     */
    public function insertData($offset, $arg) {}

    /**
     * Removes a range of characters from the node.
     * @param int $offset The position within the string to start deleting.
     * @param int $count The number of characters to delete.
     * @return void True or false.
     */
    public function deleteData($offset, $count) {}

    /**
     * Replaces the specified number of characters starting at the specified offset with the specified string.
     * @param int $offset The position within the string to start replacing.
     * @param int $count The number of characters to replace.
     * @param string $arg The new data that replaces the old string data.
     * @return void True or false.
     */
    public function replaceData($offset, $count, $arg) {}

}
