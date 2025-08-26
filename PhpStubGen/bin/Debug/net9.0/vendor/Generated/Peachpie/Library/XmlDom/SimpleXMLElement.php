<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.SimpleXMLElement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The one and only class comprising the SimpleXML extension.
 */
class SimpleXMLElement implements \Traversable, \ArrayAccess, \Pchp\Library\Spl\Countable, \Pchp\Core\IPhpConvertible, \Pchp\Core\IPhpComparable, \Pchp\Core\IPhpCloneable, \Pchp\Library\IPhpJsonSerializable, \Pchp\Core\IPhpPrintable
{
    /**
     * @param \Pchp\Core\PhpString $data
     * @param int $options
     * @param bool $dataIsUrl
     * @param string $ns
     * @param bool $is_prefix
     * @return void
     */
    public function __construct($data, $options = null, $dataIsUrl = null, $ns = null, $is_prefix = null) {}

    /**
     * String representation of the XML element.
     * @return string XML element content.
     */
    public function ToString() {}

    /**
     * String representation of the XML element.
     * @return string XML element content.
     */
    public function __toString() {}

    /**
     * Property reading (i.e. child element getter).
     * @param string $name
     * @return \Pchp\Core\PhpValue
     */
    public function __get($name) {}

    /**
     * Property writing (i.e. child element setter).
     * @param string $name
     * @param \Pchp\Core\PhpValue $value
     * @return bool
     */
    public function __set($name, $value) {}

    /**
     * Property unsetting (i.e. child element remover).
     * @param string $name
     * @return bool
     */
    public function __unset($name) {}

    /**
     * Property isset testing (i.e. child element existence test).
     * @param string $name
     * @return bool
     */
    public function __isset($name) {}

    /**
     * Alias to .
     * @param string $fileName
     * @return \Pchp\Core\PhpValue
     */
    public function saveXML($fileName = null) {}

    /**
     * Return a well-formed XML string based on this .
     * @param string $fileName
     * @return \Pchp\Core\PhpValue
     */
    public function asXML($fileName = null) {}

    /**
     * Runs an XPath query on the XML data.
     * @param string $path The XPath query string.
     * @return \Pchp\Core\PhpArray A  of s or false.
     */
    public function xpath($path) {}

    /**
     * Creates a prefix/ns context for the next XPath query.
     * @param string $prefix The namespace prefix.
     * @param string $namespaceUri The namespace URI.
     * @return bool True on success, false on error.
     */
    public function registerXPathNamespace($prefix, $namespaceUri) {}

    /**
     * Identifies the element's attributes.
     * @param string $ns Namespace URI or prefix of the attributes to identify.
     * @param bool $isPrefix If true denotes a prefix, if false it is a namespace URI.
     * @return \Peachpie\Library\XmlDom\SimpleXMLElement A new  wrapping the same element but enumerating and dumping only the matching attributes.
     */
    public function attributes($ns = null, $isPrefix = null) {}

    /**
     * Identifies the element's child elements.
     * @param string $ns Namespace URI or prefix of the elements to identify.
     * @param bool $isPrefix If true denotes a prefix, if false it is a namespace URI.
     * @return \Peachpie\Library\XmlDom\SimpleXMLElement A new  wrapping the same element but enumerating and dumping only the matching elements.
     */
    public function children($ns = null, $isPrefix = null) {}

    /**
     * Returns namespaces used by children of this node.
     * @param bool $recursive If true returns namespaces used by all children recursively.
     * @return \Pchp\Core\PhpArray An  keyed by prefix with values being namespace URIs.
     */
    public function getNamespaces($recursive = null) {}

    /**
     * Returns namespaces used by the document.
     * @param bool $recursive If true returns namespaces used by all nodes recursively.
     * @return \Pchp\Core\PhpArray An  keyed by prefix with values being namespace URIs.
     */
    public function getDocNamespaces($recursive = null) {}

    /**
     * Gets the name of the XML element.
     * @return string
     */
    public function getName() {}

    /**
     * Adds a child element to this XML element.
     * @param string $qualifiedName The qualified name of the element to add.
     * @param string $value The optional element value.
     * @param string $namespaceUri The optional element namespace URI.
     * @return \Peachpie\Library\XmlDom\SimpleXMLElement The  of the child.
     */
    public function addChild($qualifiedName, $value = null, $namespaceUri = null) {}

    /**
     * Adds an attribute to this XML element.
     * @param string $qualifiedName The qualified name of the attribute to add.
     * @param string $value The attribute value.
     * @param string $namespaceUri The optional attribute namespace URI.
     * @return void
     */
    public function addAttribute($qualifiedName, $value, $namespaceUri = null) {}

    /**
     * @param \Pchp\Core\PhpValue $index
     * @return \Pchp\Core\PhpValue
     */
    public function offsetGet($index) {}

    /**
     * @param \Pchp\Core\PhpValue $index
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function offsetSet($index, $value) {}

    /**
     * @param \Pchp\Core\PhpValue $index
     * @return void
     */
    public function offsetUnset($index) {}

    /**
     * @param \Pchp\Core\PhpValue $index
     * @return bool
     */
    public function offsetExists($index) {}

    /**
     * Count children in the element.
     * @return int
     */
    public function count() {}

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
     * In case of a non class object, boxes value to an object.
     * @return \System\Object
     */
    public function ToClass() {}

    /**
     * Converts the object to array.
     * @return \Pchp\Core\PhpArray
     */
    public function ToArray() {}

    /**
     * Compares the current instance with another object using default comparer.
     * @param \Pchp\Core\PhpValue $obj Object to compare with.
     * @return int Negative, Positive or Zero.
     */
    public function Compare($obj) {}

    /**
     * Returns the object clone.
     * @return \System\Object
     */
    public function Clone() {}

}
