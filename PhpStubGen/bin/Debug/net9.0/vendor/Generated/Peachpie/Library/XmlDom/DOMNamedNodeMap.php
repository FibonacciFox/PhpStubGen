<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.DOMNamedNodeMap
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DOMNamedNodeMap implements \Iterator
{
    /**
     * @var int
     * The number of nodes in the map. The range of valid child node indices is 0 to  - 1 inclusive.
     */
    public $length;

    /**
     * The number of nodes in the map.
     * @return int
     */
    public function count() {}

    /**
     * Retrieves a node specified by name.
     * @param string $name The (local) name of the node to retrieve.
     * @return \Peachpie\Library\XmlDom\DOMNode A node with the specified (local) node name or null if no node is found.
     */
    public function getNamedItem($name) {}

    /**
     * Not implemented in PHP 5.1.6.
     * @param \Peachpie\Library\XmlDom\DOMNode $item
     * @return \Peachpie\Library\XmlDom\DOMNode
     */
    public function setNamedItem($item) {}

    /**
     * Not implemented in PHP 5.1.6.
     * @param string $name
     * @return \Peachpie\Library\XmlDom\DOMNode
     */
    public function removeNamedItem($name) {}

    /**
     * Retrieves a node specified by an index.
     * @param int $index The index.
     * @return \Peachpie\Library\XmlDom\DOMNode The node or null if  is invalid.
     */
    public function item($index) {}

    /**
     * Retrieves a node specified by local name and namespace URI.
     * @param string $namespaceUri The namespace URI.
     * @param string $localName The local name.
     * @return \Peachpie\Library\XmlDom\DOMNode A node with the specified local name and namespace URI, or null if no node is found.
     */
    public function getNamedItemNS($namespaceUri, $localName) {}

    /**
     * Not implemented in PHP 5.1.6.
     * @param \Peachpie\Library\XmlDom\DOMNode $item
     * @return \Peachpie\Library\XmlDom\DOMNode
     */
    public function setNamedItemNS($item) {}

    /**
     * Not implemented in PHP 5.1.6.
     * @param string $namespaceUri
     * @param string $localName
     * @return \Peachpie\Library\XmlDom\DOMNode
     */
    public function removeNamedItemNS($namespaceUri, $localName) {}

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
