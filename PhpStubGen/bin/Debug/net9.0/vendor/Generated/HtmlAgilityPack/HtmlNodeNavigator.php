<?php
declare(strict_types=1);

namespace HtmlAgilityPack;

/**
 * Stub generated from .NET type HtmlAgilityPack.HtmlNodeNavigator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an HTML navigator on an HTML document seen as a data store.
 */
class HtmlNodeNavigator extends \System\Xml\XPath\XPathNavigator
{
    /**
     * @var string
     * Gets the base URI for the current node. Always returns string.Empty in the case of HtmlNavigator implementation.
     */
    public $BaseURI;

    /**
     * @var \HtmlAgilityPack\HtmlDocument
     * Gets the current HTML document.
     */
    public $CurrentDocument;

    /**
     * @var \HtmlAgilityPack\HtmlNode
     * Gets the current HTML node.
     */
    public $CurrentNode;

    /**
     * @var bool
     * Gets a value indicating whether the current node has child nodes.
     */
    public $HasAttributes;

    /**
     * @var bool
     * Gets a value indicating whether the current node has child nodes.
     */
    public $HasChildren;

    /**
     * @var bool
     * Gets a value indicating whether the current node is an empty element.
     */
    public $IsEmptyElement;

    /**
     * @var string
     * Gets the name of the current HTML node without the namespace prefix.
     */
    public $LocalName;

    /**
     * @var string
     * Gets the qualified name of the current node.
     */
    public $Name;

    /**
     * @var string
     * Gets the namespace URI (as defined in the W3C Namespace Specification) of the current node. Always returns string.Empty in the case of HtmlNavigator implementation.
     */
    public $NamespaceURI;

    /**
     * @var \System\Xml\XmlNameTable
     * Gets the  associated with this implementation.
     */
    public $NameTable;

    /**
     * @var \System\Xml\XPath\XPathNodeType
     * Gets the type of the current node.
     */
    public $NodeType;

    /**
     * @var string
     * Gets the prefix associated with the current node. Always returns string.Empty in the case of HtmlNavigator implementation.
     */
    public $Prefix;

    /**
     * @var string
     * Gets the text value of the current node.
     */
    public $Value;

    /**
     * @var string
     * Gets the xml:lang scope for the current node. Always returns string.Empty in the case of HtmlNavigator implementation.
     */
    public $XmlLang;

    /**
     * Creates a new HtmlNavigator positioned at the same node as this HtmlNavigator.
     * @return \System\Xml\XPath\XPathNavigator A new HtmlNavigator object positioned at the same node as the original HtmlNavigator.
     */
    public function Clone() {}

    /**
     * Gets the value of the HTML attribute with the specified LocalName and NamespaceURI.
     * @param string $localName The local name of the HTML attribute.
     * @param string $namespaceURI The namespace URI of the attribute. Unsupported with the HtmlNavigator implementation.
     * @return string The value of the specified HTML attribute. String.Empty or null if a matching attribute is not found or if the navigator is not positioned on an element node.
     */
    public function GetAttribute($localName, $namespaceURI) {}

    /**
     * Returns the value of the namespace node corresponding to the specified local name. Always returns string.Empty for the HtmlNavigator implementation.
     * @param string $name The local name of the namespace node.
     * @return string Always returns string.Empty for the HtmlNavigator implementation.
     */
    public function GetNamespace($name) {}

    /**
     * Determines whether the current HtmlNavigator is at the same position as the specified HtmlNavigator.
     * @param \System\Xml\XPath\XPathNavigator $other The HtmlNavigator that you want to compare against.
     * @return bool true if the two navigators have the same position, otherwise, false.
     */
    public function IsSamePosition($other) {}

    /**
     * Moves to the same position as the specified HtmlNavigator.
     * @param \System\Xml\XPath\XPathNavigator $other The HtmlNavigator positioned on the node that you want to move to.
     * @return bool true if successful, otherwise false. If false, the position of the navigator is unchanged.
     */
    public function MoveTo($other) {}

    /**
     * Moves to the HTML attribute with matching LocalName and NamespaceURI.
     * @param string $localName The local name of the HTML attribute.
     * @param string $namespaceURI The namespace URI of the attribute. Unsupported with the HtmlNavigator implementation.
     * @return bool true if the HTML attribute is found, otherwise, false. If false, the position of the navigator does not change.
     */
    public function MoveToAttribute($localName, $namespaceURI) {}

    /**
     * Moves to the first sibling of the current node.
     * @return bool true if the navigator is successful moving to the first sibling node, false if there is no first sibling or if the navigator is currently positioned on an attribute node.
     */
    public function MoveToFirst() {}

    /**
     * Moves to the first HTML attribute.
     * @return bool true if the navigator is successful moving to the first HTML attribute, otherwise, false.
     */
    public function MoveToFirstAttribute() {}

    /**
     * Moves to the first child of the current node.
     * @return bool true if there is a first child node, otherwise false.
     */
    public function MoveToFirstChild() {}

    /**
     * Moves the XPathNavigator to the first namespace node of the current element. Always returns false for the HtmlNavigator implementation.
     * @param \System\Xml\XPath\XPathNamespaceScope $scope An XPathNamespaceScope value describing the namespace scope.
     * @return bool Always returns false for the HtmlNavigator implementation.
     */
    public function MoveToFirstNamespace($scope) {}

    /**
     * Moves to the node that has an attribute of type ID whose value matches the specified string.
     * @param string $id A string representing the ID value of the node to which you want to move. This argument does not need to be atomized.
     * @return bool true if the move was successful, otherwise false. If false, the position of the navigator is unchanged.
     */
    public function MoveToId($id) {}

    /**
     * Moves the XPathNavigator to the namespace node with the specified local name. Always returns false for the HtmlNavigator implementation.
     * @param string $name The local name of the namespace node.
     * @return bool Always returns false for the HtmlNavigator implementation.
     */
    public function MoveToNamespace($name) {}

    /**
     * Moves to the next sibling of the current node.
     * @return bool true if the navigator is successful moving to the next sibling node, false if there are no more siblings or if the navigator is currently positioned on an attribute node. If false, the position of the navigator is unchanged.
     */
    public function MoveToNext() {}

    /**
     * Moves to the next HTML attribute.
     * @return bool
     */
    public function MoveToNextAttribute() {}

    /**
     * Moves the XPathNavigator to the next namespace node. Always returns falsefor the HtmlNavigator implementation.
     * @param \System\Xml\XPath\XPathNamespaceScope $scope An XPathNamespaceScope value describing the namespace scope.
     * @return bool Always returns false for the HtmlNavigator implementation.
     */
    public function MoveToNextNamespace($scope) {}

    /**
     * Moves to the parent of the current node.
     * @return bool true if there is a parent node, otherwise false.
     */
    public function MoveToParent() {}

    /**
     * Moves to the previous sibling of the current node.
     * @return bool true if the navigator is successful moving to the previous sibling node, false if there is no previous sibling or if the navigator is currently positioned on an attribute node.
     */
    public function MoveToPrevious() {}

    /**
     * Moves to the root node to which the current node belongs.
     * @return void
     */
    public function MoveToRoot() {}

}
