<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.XMLReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The XMLReader extension is an XML pull parser. The reader acts as a cursor going forward on the document stream and stopping at each node on the way.
 */
class XMLReader
{
    /**
     * @var int
     * The number of attributes on the node.
     */
    public $attributeCount;

    /**
     * @var \System\Object
     * The base URI of the node.
     */
    public $baseURI;

    /**
     * @var int
     * Depth of the node in the tree, starting at 0.
     */
    public $depth;

    /**
     * @var bool
     * Indicates if node has attributes.
     */
    public $hasAttributes;

    /**
     * @var bool
     * Indicates if node has a text value.
     */
    public $hasValue;

    /**
     * @var bool
     * Indicates if attribute is defaulted from DTD.
     */
    public $isDefault;

    /**
     * @var bool
     * Indicates if node is an empty element tag.
     */
    public $isEmptyElement;

    /**
     * @var string
     * The local name of the node.
     */
    public $localName;

    /**
     * @var string
     * The qualified name of the node.
     */
    public $name;

    /**
     * @var string
     * The URI of the namespace associated with the node.
     */
    public $namespaceURI;

    /**
     * @var int
     * The node type for the node.
     */
    public $nodeType;

    /**
     * @var string
     * The prefix of the namespace associated with the node.
     */
    public $prefix;

    /**
     * @var string
     * The text value of the node.
     */
    public $value;

    /**
     * @var string
     * The xml:lang scope which the node resides.
     */
    public $xmlLang;

    /**
     * Closes the input the XMLReader object is currently parsing.
     * @return bool TRUE on success or FALSE on failure.
     */
    public function close() {}

    /**
     * Currently not supported.
     * @param \Peachpie\Library\XmlDom\DOMNode $basenode
     * @return bool
     */
    public function expand($basenode = null) {}

    /**
     * Returns the value of a named attribute or NULL if the attribute does not exist or not positioned on an element node.
     * @param string $name The name of the attribute.
     * @return string The value of the attribute, or NULL if no attribute with the given name is found or not positioned on an element node.
     */
    public function getAttribute($name) {}

    /**
     * Returns the value of an attribute based on its position or an empty string if attribute does not exist or not positioned on an element node.
     * @param int $index The position of the attribute.
     * @return string The value of the attribute, or NULL if no attribute exists at index or is not positioned on the element.
     */
    public function getAttributeNo($index) {}

    /**
     * Returns the value of an attribute by name and namespace URI or an empty string if attribute does not exist or not positioned on an element node.
     * @param string $localName The local name.
     * @param string $namespaceURI The namespace URI.
     * @return string The value of the attribute, or NULL if no attribute with the given localName and namespaceURI is found or not positioned of element.
     */
    public function getAttributeNs($localName, $namespaceURI) {}

    /**
     * Indicates if specified property has been set.
     * @param int $property One of the parser option constants.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public function getParserProperty($property) {}

    /**
     * Returns a boolean indicating if the document being parsed is currently valid.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public function isValid() {}

    /**
     * Lookup in scope namespace for a given prefix.
     * @param string $prefix String containing the prefix.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public function lookupNamespace($prefix) {}

    /**
     * Positions cursor on the named attribute.
     * @param string $name The name of the attribute.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public function moveToAttribute($name) {}

    /**
     * Positions cursor on attribute based on its position.
     * @param int $index The position of the attribute.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public function moveToAttributeNo($index) {}

    /**
     * Positions cursor on the named attribute in specified namespace.
     * @param string $localName The local name.
     * @param string $namespaceURI The namespace URI.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public function moveToAttributeNs($localName, $namespaceURI) {}

    /**
     * Moves cursor to the parent Element of current Attribute.
     * @return bool Returns TRUE if successful and FALSE if it fails or not positioned on Attribute when this method is called.
     */
    public function moveToElement() {}

    /**
     * Moves cursor to the first Attribute.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public function moveToFirstAttribute() {}

    /**
     * Moves cursor to the next Attribute if positioned on an Attribute or moves to first attribute if positioned on an Element.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public function moveToNextAttribute() {}

    /**
     * Positions cursor on the next node skipping all subtrees.
     * @param string $localname The name of the next node to move to.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public function next($localname = null) {}

    /**
     * Set the URI containing the XML document to be parsed.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $URI URI pointing to the document.
     * @param string $encoding The document encoding or NULL.
     * @param int $options A bitmask of the LIBXML_* constants.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public function open($ctx, $URI, $encoding = null, $options = null) {}

    /**
     * Moves cursor to the next node in the document.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public function read() {}

    /**
     * Reads the contents of the current node, including child nodes and markup.
     * @return string Returns the contents of the current node as a string. Empty string on failure.
     */
    public function readInnerXML() {}

    /**
     * Reads the contents of the current node, including the node itself.
     * @return string Returns the contents of current node, including itself, as a string. Empty string on failure.
     */
    public function readOuterXML() {}

    /**
     * Reads the contents of the current node as a string.
     * @return string Returns the content of the current node as a string. Empty string on failure.
     */
    public function readString() {}

    /**
     * Set parser options. The options must be set after  or are called and before the first  call.
     * @param int $property One of the parser option constants.
     * @param bool $newValue If set to TRUE the option will be enabled otherwise will be disabled.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public function setParserProperty($property, $newValue) {}

    /**
     * Currently not supported.
     * @param string $filename
     * @return bool
     */
    public function setRelaxNGSchema($filename) {}

    /**
     * Currently not supported.
     * @param string $source
     * @return bool
     */
    public function setRelaxNGSchemaSource($source) {}

    /**
     * Currently not supported.
     * @param string $filename
     * @return bool
     */
    public function setSchema($filename) {}

    /**
     * Set the data containing the XML to parse.
     * @param string $source String containing the XML to be parsed.
     * @param string $encoding The document encoding or NULL.
     * @param int $options A bitmask of the LIBXML_* constants.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public function xml($source, $encoding = null, $options = null) {}

}
