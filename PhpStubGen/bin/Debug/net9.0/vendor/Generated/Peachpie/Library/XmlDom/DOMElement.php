<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.DOMElement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DOMElement extends \Peachpie\Library\XmlDom\DOMNode
{
    /**
     * @var string
     * Returns the name of the element.
     */
    public $nodeName;

    /**
     * @var string
     * Returns or sets the value (inner text) of the element.
     */
    public $nodeValue;

    /**
     * @var string
     * Returns the namespace URI of the node.
     */
    public $namespaceURI;

    /**
     * @var int
     * Returns the type of the node ().
     */
    public $nodeType;

    /**
     * @var \Peachpie\Library\XmlDom\DOMNamedNodeMap
     * Returns a map of attributes of this node (see ).
     */
    public $attributes;

    /**
     * @var string
     * Returns the tag name.
     */
    public $tagName;

    /**
     * @var \Pchp\Core\PhpValue
     * Not implemented in PHP 7.1.1, always returns NULL.
     */
    public $schemaTypeInfo;

    /**
     * @param string $name
     * @param string $value
     * @param string $namespaceUri
     * @return void
     */
    public function __construct($name, $value = null, $namespaceUri = null) {}

    /**
     * Returns the value of an attribute.
     * @param string $name The attribute name.
     * @return string The attribute value or empty string.
     */
    public function getAttribute($name) {}

    /**
     * Returns the value of an attribute.
     * @param string $namespaceUri The attribute namespace URI.
     * @param string $localName The attribute local name.
     * @return string The attribute value or empty string.
     */
    public function getAttributeNS($namespaceUri, $localName) {}

    /**
     * Sets the value of a attribute (creates new one if it does not exist).
     * @param string $name The attribute name.
     * @param string $value The attribute value.
     * @return bool True on success, false on failure.
     */
    public function setAttribute($name, $value) {}

    /**
     * Sets the value of a attribute (creates new one if it does not exist).
     * @param string $namespaceUri The attribute namespace URI.
     * @param string $qualifiedName The attribute qualified name.
     * @param string $value The attribute value.
     * @return bool True on success, false on failure.
     */
    public function setAttributeNS($namespaceUri, $qualifiedName, $value) {}

    /**
     * Removes an attribute.
     * @param string $name The attribute name.
     * @return bool True on success, false on failure.
     */
    public function removeAttribute($name) {}

    /**
     * Removes an attribute.
     * @param string $namespaceUri The attribute namespace URI.
     * @param string $localName The attribute local name.
     * @return bool True on success, false on failure.
     */
    public function removeAttributeNS($namespaceUri, $localName) {}

    /**
     * Returns an attribute node.
     * @param string $name The attribute name.
     * @return \Peachpie\Library\XmlDom\DOMAttr The attribute or false.
     */
    public function getAttributeNode($name) {}

    /**
     * Returns an attribute node.
     * @param string $namespaceUri The attribute namespace URI.
     * @param string $localName The attribute local name.
     * @return \Peachpie\Library\XmlDom\DOMAttr The attribute or false.
     */
    public function getAttributeNodeNS($namespaceUri, $localName) {}

    /**
     * Adds new attribute node to the element.
     * @param \Peachpie\Library\XmlDom\DOMAttr $attribute The attribute node.
     * @return \Peachpie\Library\XmlDom\DOMAttr Old node if the attribute has been replaced or null.
     */
    public function setAttributeNode($attribute) {}

    /**
     * Adds new attribute node to the element.
     * @param \Peachpie\Library\XmlDom\DOMAttr $attribute The attribute node.
     * @return \Peachpie\Library\XmlDom\DOMAttr Old node if the attribute has been replaced or null.
     */
    public function setAttributeNodeNS($attribute) {}

    /**
     * Removes an attribute node from the element.
     * @param \Peachpie\Library\XmlDom\DOMAttr $attribute The attribute node.
     * @return \Peachpie\Library\XmlDom\DOMAttr Old node if the attribute has been removed or null.
     */
    public function removeAttributeNode($attribute) {}

    /**
     * Checks whether an attribute exists.
     * @param string $name The attribute name.
     * @return bool True or false.
     */
    public function hasAttribute($name) {}

    /**
     * Checks whether an attribute exists.
     * @param string $namespaceUri The attribute namespace URI.
     * @param string $localName The attribute local name.
     * @return bool True or false.
     */
    public function hasAttributeNS($namespaceUri, $localName) {}

    /**
     * Gets all descendant elements with the matching tag name.
     * @param string $name The tag name. Use * to return all elements within the element tree.
     * @return \Peachpie\Library\XmlDom\DOMNodeList A .
     */
    public function getElementsByTagName($name) {}

    /**
     * Gets all descendant elements with the matching namespace URI and local name.
     * @param string $namespaceUri The namespace URI.
     * @param string $localName The local name. Use * to return all elements within the element tree.
     * @return \Peachpie\Library\XmlDom\DOMNodeList A .
     */
    public function getElementsByTagNameNS($namespaceUri, $localName) {}

    /**
     * Not implemented in PHP 5.1.6.
     * @param string $name
     * @param bool $isId
     * @return void
     */
    public function setIdAttribute($name, $isId) {}

    /**
     * Not implemented in PHP 5.1.6.
     * @param string $namespaceUri
     * @param string $localName
     * @param bool $isId
     * @return void
     */
    public function setIdAttributeNS($namespaceUri, $localName, $isId) {}

    /**
     * Not implemented in PHP 5.1.6.
     * @param \Peachpie\Library\XmlDom\DOMAttr $attribute
     * @param bool $isId
     * @return void
     */
    public function setIdAttributeNode($attribute, $isId) {}

}
