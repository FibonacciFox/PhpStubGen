<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.DOMNode
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DOMNode implements \Pchp\Core\IPhpPrintable
{
    /**
     * @var string
     * Returns the name of the node (exact meaning depends on the particular subtype).
     */
    public $nodeName;

    /**
     * @var string
     * Returns or sets the value of the node (exact meaning depends on the particular subtype).
     */
    public $nodeValue;

    /**
     * @var int
     * Returns the type of the node (to be overriden).
     */
    public $nodeType;

    /**
     * @var \Peachpie\Library\XmlDom\DOMNode
     * Returns the parent of the node.
     */
    public $parentNode;

    /**
     * @var \Peachpie\Library\XmlDom\DOMNodeList
     * Returns all children of the node.
     */
    public $childNodes;

    /**
     * @var \Peachpie\Library\XmlDom\DOMNode
     * Returns the first child of the node.
     */
    public $firstChild;

    /**
     * @var \Peachpie\Library\XmlDom\DOMNode
     * Returns the last child of the node.
     */
    public $lastChild;

    /**
     * @var \Peachpie\Library\XmlDom\DOMNode
     * Returns the previous sibling of the node.
     */
    public $previousSibling;

    /**
     * @var \Peachpie\Library\XmlDom\DOMNode
     * Returns the next sibling of the node.
     */
    public $nextSibling;

    /**
     * @var \Peachpie\Library\XmlDom\DOMNamedNodeMap
     * Returns a map of attributes of this node (overriden in ).
     */
    public $attributes;

    /**
     * @var \Peachpie\Library\XmlDom\DOMDocument
     * This function returns the document the current node belongs to.
     */
    public $ownerDocument;

    /**
     * @var string
     * Returns the namespace URI of the node.
     */
    public $namespaceURI;

    /**
     * @var string
     * Returns or sets the namespace prefix of the node.
     */
    public $prefix;

    /**
     * @var string
     * Returns the local name of the node.
     */
    public $localName;

    /**
     * @var string
     * Returns the base URI of the node.
     */
    public $baseURI;

    /**
     * @var string
     * Returns or sets the text content of the node.
     */
    public $textContent;

    /**
     * Adds a new child before a reference node.
     * @param \Peachpie\Library\XmlDom\DOMNode $newnode The new node.
     * @param \Peachpie\Library\XmlDom\DOMNode $refnode The reference node. If not supplied,  is appended to the children.
     * @return \Peachpie\Library\XmlDom\DOMNode The inserted node.
     */
    public function insertBefore($newnode, $refnode = null) {}

    /**
     * Replaces a child node.
     * @param \Peachpie\Library\XmlDom\DOMNode $newnode The new node.
     * @param \Peachpie\Library\XmlDom\DOMNode $oldnode The old node.
     * @return \Peachpie\Library\XmlDom\DOMNode The inserted node.
     */
    public function replaceChild($newnode, $oldnode) {}

    /**
     * Adds a new child at the end of the children.
     * @param \Peachpie\Library\XmlDom\DOMNode $newnode The node to add.
     * @return \Peachpie\Library\XmlDom\DOMNode The node added.
     */
    public function appendChild($newnode) {}

    /**
     * Removes a child from the list of children.
     * @param \Peachpie\Library\XmlDom\DOMNode $oldnode The node to remove.
     * @return \Peachpie\Library\XmlDom\DOMNode The removed node.
     */
    public function removeChild($oldnode) {}

    /**
     * Checks if the node has children.
     * @return bool True if this node has children, false otherwise.
     */
    public function hasChildNodes() {}

    /**
     * Checks if the node has attributes.
     * @return bool True if this node has attributes, false otherwise.
     */
    public function hasAttributes() {}

    /**
     * Gets the namespace prefix of the node based on the namespace URI.
     * @param string $namespaceURI The namespace URI.
     * @return string The prefix of the namespace or null.
     */
    public function lookupPrefix($namespaceURI) {}

    /**
     * Gets the namespace URI of the node based on the prefix.
     * @param string $prefix The prefix.
     * @return string The namespace URI or null.
     */
    public function lookupNamespaceUri($prefix) {}

    /**
     * Determines whether the given URI is the default namespace.
     * @param string $namespaceURI The namespace URI.
     * @return bool True or false.
     */
    public function isDefaultNamespace($namespaceURI) {}

    /**
     * Normalizes the node.
     * @return void
     */
    public function normalize() {}

    /**
     * Creates a copy of the node.
     * @param bool $deep Indicates whether to copy all descendant nodes. This parameter is defaulted to false.
     * @return \Peachpie\Library\XmlDom\DOMNode The cloned node.
     */
    public function cloneNode($deep = null) {}

    /**
     * Indicates if two nodes are the same node.
     * @param \Peachpie\Library\XmlDom\DOMNode $anotherNode The other node.
     * @return bool True or false.
     */
    public function isSameNode($anotherNode) {}

    /**
     * Checks if a feature is supported for the specified version.
     * @param string $feature The feature to test.
     * @param string $version The version number of the  to test.
     * @return bool True or false.
     */
    public function isSupported($feature, $version) {}

    /**
     * Canonicalize nodes to a string.
     * @param bool $exclusive Enable exclusive parsing of only the nodes matched by the provided xpath or namespace prefixes.
     * @param bool $with_comments Retain comments in output.
     * @param \Pchp\Core\PhpArray $xpath An array of xpaths to filter the nodes by.
     * @param \Pchp\Core\PhpArray $ns_prefixes An array of namespace prefixes to filter the nodes by.
     * @return \Pchp\Core\PhpString Returns canonicalized nodes as a string or FALSE on failure.
     */
    public function C14N($exclusive = null, $with_comments = null, $xpath = null, $ns_prefixes = null) {}

    /**
     * Canonicalize nodes to a file.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $uri Path to write the output to.
     * @param bool $exclusive Enable exclusive parsing of only the nodes matched by the provided xpath or namespace prefixes.
     * @param bool $with_comments Retain comments in output.
     * @param \Pchp\Core\PhpArray $xpath An array of xpaths to filter the nodes by.
     * @param \Pchp\Core\PhpArray $ns_prefixes An array of namespace prefixes to filter the nodes by.
     * @return int Number of bytes written or FALSE on failure
     */
    public function C14NFile($ctx, $uri, $exclusive = null, $with_comments = null, $xpath = null, $ns_prefixes = null) {}

    /**
     * Gets line number for where the node is defined.
     * @return int Always returns the line number where the node was defined in.
     */
    public function getLineNo() {}

    /**
     * Gets an XPath location path for the node.
     * @return string Returns a  containing the XPath, or NULL in case of an error.
     */
    public function getNodePath() {}

}
