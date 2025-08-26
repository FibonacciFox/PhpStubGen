<?php
declare(strict_types=1);

namespace HtmlAgilityPack;

/**
 * Stub generated from .NET type HtmlAgilityPack.HtmlNode
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an HTML node.
 */
class HtmlNode implements \System\Xml\XPath\IXPathNavigable
{
    /**
     * @var \HtmlAgilityPack\HtmlAttributeCollection
     * Gets the collection of HTML attributes for this node. May not be null.
     */
    public $Attributes;

    /**
     * @var \HtmlAgilityPack\HtmlNodeCollection
     * Gets all the children of the node.
     */
    public $ChildNodes;

    /**
     * @var bool
     * Gets a value indicating if this node has been closed or not.
     */
    public $Closed;

    /**
     * @var \HtmlAgilityPack\HtmlAttributeCollection
     * Gets the collection of HTML attributes for the closing tag. May not be null.
     */
    public $ClosingAttributes;

    /**
     * @var \HtmlAgilityPack\HtmlNode
     * Gets the closing tag of the node, null if the node is self-closing.
     */
    public $EndNode;

    /**
     * @var \HtmlAgilityPack\HtmlNode
     * Gets the first child of the node.
     */
    public $FirstChild;

    /**
     * @var bool
     * Gets a value indicating whether the current node has any attributes.
     */
    public $HasAttributes;

    /**
     * @var bool
     * Gets a value indicating whether this node has any child nodes.
     */
    public $HasChildNodes;

    /**
     * @var bool
     * Gets a value indicating whether the current node has any attributes on the closing tag.
     */
    public $HasClosingAttributes;

    /**
     * @var string
     * Gets or sets the value of the 'id' HTML attribute. The document must have been parsed using the OptionUseIdAttribute set to true.
     */
    public $Id;

    /**
     * @var string
     * Gets or Sets the HTML between the start and end tags of the object.
     */
    public $InnerHtml;

    /**
     * @var string
     * Gets the text between the start and end tags of the object.
     */
    public $InnerText;

    /**
     * @var \HtmlAgilityPack\HtmlNode
     * Gets the last child of the node.
     */
    public $LastChild;

    /**
     * @var int
     * Gets the line number of this node in the document.
     */
    public $Line;

    /**
     * @var int
     * Gets the column number of this node in the document.
     */
    public $LinePosition;

    /**
     * @var int
     * Gets the stream position of the area between the opening and closing tag of the node, relative to the start of the document.
     */
    public $InnerStartIndex;

    /**
     * @var int
     * Gets the stream position of the area of the beginning of the tag, relative to the start of the document.
     */
    public $OuterStartIndex;

    /**
     * @var int
     * Gets the length of the area between the opening and closing tag of the node.
     */
    public $InnerLength;

    /**
     * @var int
     * Gets the length of the entire node, opening and closing tag included.
     */
    public $OuterLength;

    /**
     * @var string
     * Gets or sets this node's name.
     */
    public $Name;

    /**
     * @var \HtmlAgilityPack\HtmlNode
     * Gets the HTML node immediately following this element.
     */
    public $NextSibling;

    /**
     * @var \HtmlAgilityPack\HtmlNodeType
     * Gets the type of this node.
     */
    public $NodeType;

    /**
     * @var string
     * The original unaltered name of the tag
     */
    public $OriginalName;

    /**
     * @var string
     * Gets or Sets the object and its content in HTML.
     */
    public $OuterHtml;

    /**
     * @var \HtmlAgilityPack\HtmlDocument
     * Gets the  to which this node belongs.
     */
    public $OwnerDocument;

    /**
     * @var \HtmlAgilityPack\HtmlNode
     * Gets the parent of this node (for nodes that can have parents).
     */
    public $ParentNode;

    /**
     * @var \HtmlAgilityPack\HtmlNode
     * Gets the node immediately preceding this node.
     */
    public $PreviousSibling;

    /**
     * @var int
     * Gets the stream position of this node in the document, relative to the start of the document.
     */
    public $StreamPosition;

    /**
     * @var string
     * Gets a valid XPath string that points to this node
     */
    public $XPath;

    /**
     * @var int
     * The depth of the node relative to the opening root html element. This value is used to determine if a document has to many nested html nodes which can cause stack overflows
     */
    public $Depth;

    /**
     * @method \HtmlAgilityPack\HtmlNode CloneNode(string $newName, bool $deep)
     * @method \HtmlAgilityPack\HtmlNode CloneNode(bool $deep)
     * @method void CopyFrom(\HtmlAgilityPack\HtmlNode $node, bool $deep)
     * @method int GetAttributeValue(string $name, int $def)
     * @method bool GetAttributeValue(string $name, bool $def)
     * @method \HtmlAgilityPack\HtmlNode RemoveChild(\HtmlAgilityPack\HtmlNode $oldChild, bool $keepGrandChildren)
     * @method void WriteContentTo(\System\IO\TextWriter $outText, int $level)
     * @method void WriteTo(\System\IO\TextWriter $outText, int $level)
     * @method void WriteTo(\System\Xml\XmlWriter $writer)
     * @method void AddClass(string $name, bool $throwError)
     * @method void RemoveClass(bool $throwError)
     * @method void RemoveClass(string $name)
     * @method void RemoveClass(string $name, bool $throwError)
     * @method void ReplaceClass(string $newClass, string $oldClass, bool $throwError)
     * @method \HtmlAgilityPack\HtmlNodeCollection SelectNodes(\System\Xml\XPath\XPathExpression $xpath)
     * @method \HtmlAgilityPack\HtmlNode SelectSingleNode(\System\Xml\XPath\XPathExpression $xpath)
     */
    /**
     * Gets direct inner text.
     * @return string The direct inner text.
     */
    public function GetDirectInnerText() {}

    /**
     * Determines if an element node can be kept overlapped.
     * @param string $name The name of the element node to check. May not be null.
     * @return bool true if the name is the name of an element node that can be kept overlapped, false otherwise.
     */
    public static function CanOverlapElement($name) {}

    /**
     * Creates an HTML node from a string representing literal HTML.
     * @param string $html The HTML text.
     * @return \HtmlAgilityPack\HtmlNode The newly created node instance.
     */
    public static function CreateNode($html) {}

    /**
     * Determines if an element node is a CDATA element node.
     * @param string $name The name of the element node to check. May not be null.
     * @return bool true if the name is the name of a CDATA element node, false otherwise.
     */
    public static function IsCDataElement($name) {}

    /**
     * Determines if an element node is closed.
     * @param string $name The name of the element node to check. May not be null.
     * @return bool true if the name is the name of a closed element node, false otherwise.
     */
    public static function IsClosedElement($name) {}

    /**
     * Determines if an element node is defined as empty.
     * @param string $name The name of the element node to check. May not be null.
     * @return bool true if the name is the name of an empty element node, false otherwise.
     */
    public static function IsEmptyElement($name) {}

    /**
     * Determines if a text corresponds to the closing tag of an node that can be kept overlapped.
     * @param string $text The text to check. May not be null.
     * @return bool true or false.
     */
    public static function IsOverlappedClosingElement($text) {}

    /**
     * Adds the specified node to the end of the list of children of this node.
     * @param \HtmlAgilityPack\HtmlNode $newChild The node to add. May not be null.
     * @return \HtmlAgilityPack\HtmlNode The node added.
     */
    public function AppendChild($newChild) {}

    /**
     * Sets child nodes identifier.
     * @param \HtmlAgilityPack\HtmlNode $chilNode The chil node.
     * @return void
     */
    public function SetChildNodesId($chilNode) {}

    /**
     * Adds the specified node to the end of the list of children of this node.
     * @param \HtmlAgilityPack\HtmlNodeCollection $newChildren The node list to add. May not be null.
     * @return void
     */
    public function AppendChildren($newChildren) {}

    /**
     * Creates a duplicate of the node
     * @return \HtmlAgilityPack\HtmlNode
     */
    public function Clone() {}

    /**
     * Creates a duplicate of the node and changes its name at the same time.
     * @param string $newName The new name of the cloned node. May not be null.
     * @return \HtmlAgilityPack\HtmlNode The cloned node.
     */
    public function CloneNode($newName) {}

    /**
     * Creates a duplicate of the node and the subtree under it.
     * @param \HtmlAgilityPack\HtmlNode $node The node to duplicate. May not be null.
     * @return void
     */
    public function CopyFrom($node) {}

    /**
     * Gets first generation child node matching name
     * @param string $name
     * @return \HtmlAgilityPack\HtmlNode
     */
    public function Element($name) {}

    /**
     * Gets data attribute.
     * @param string $key The key.
     * @return \HtmlAgilityPack\HtmlAttribute The data attribute.
     */
    public function GetDataAttribute($key) {}

    /**
     * Helper method to get the value of an attribute of this node. If the attribute is not found, the default value will be returned.
     * @param string $name The name of the attribute to get. May not be null.
     * @param string $def The default value to return if not found.
     * @return string The value of the attribute if found, the default value if not found.
     */
    public function GetAttributeValue($name, $def) {}

    /**
     * Inserts the specified node immediately after the specified reference node.
     * @param \HtmlAgilityPack\HtmlNode $newChild The node to insert. May not be null.
     * @param \HtmlAgilityPack\HtmlNode $refChild The node that is the reference node. The newNode is placed after the refNode.
     * @return \HtmlAgilityPack\HtmlNode The node being inserted.
     */
    public function InsertAfter($newChild, $refChild) {}

    /**
     * Inserts the specified node immediately before the specified reference node.
     * @param \HtmlAgilityPack\HtmlNode $newChild The node to insert. May not be null.
     * @param \HtmlAgilityPack\HtmlNode $refChild The node that is the reference node. The newChild is placed before this node.
     * @return \HtmlAgilityPack\HtmlNode The node being inserted.
     */
    public function InsertBefore($newChild, $refChild) {}

    /**
     * Adds the specified node to the beginning of the list of children of this node.
     * @param \HtmlAgilityPack\HtmlNode $newChild The node to add. May not be null.
     * @return \HtmlAgilityPack\HtmlNode The node added.
     */
    public function PrependChild($newChild) {}

    /**
     * Adds the specified node list to the beginning of the list of children of this node.
     * @param \HtmlAgilityPack\HtmlNodeCollection $newChildren The node list to add. May not be null.
     * @return void
     */
    public function PrependChildren($newChildren) {}

    /**
     * Removes node from parent collection
     * @return void
     */
    public function Remove() {}

    /**
     * Removes all the children and/or attributes of the current node.
     * @return void
     */
    public function RemoveAll() {}

    /**
     * Removes all the children of the current node.
     * @return void
     */
    public function RemoveAllChildren() {}

    /**
     * Removes all id for node described by node.
     * @param \HtmlAgilityPack\HtmlNode $node The node.
     * @return void
     */
    public function RemoveAllIDforNode($node) {}

    /**
     * Move a node already associated and append it to this node instead.
     * @param \HtmlAgilityPack\HtmlNode $child The child node to move.
     * @return void
     */
    public function MoveChild($child) {}

    /**
     * Move a children collection already associated and append it to this node instead.
     * @param \HtmlAgilityPack\HtmlNodeCollection $children The children collection already associated to move to another node.
     * @return void
     */
    public function MoveChildren($children) {}

    /**
     * Removes the children collection for this node.
     * @param \HtmlAgilityPack\HtmlNodeCollection $oldChildren The old children collection to remove.
     * @return void
     */
    public function RemoveChildren($oldChildren) {}

    /**
     * Removes the specified child node.
     * @param \HtmlAgilityPack\HtmlNode $oldChild The node being removed. May not be null.
     * @return \HtmlAgilityPack\HtmlNode The node removed.
     */
    public function RemoveChild($oldChild) {}

    /**
     * Replaces the child node oldChild with newChild node.
     * @param \HtmlAgilityPack\HtmlNode $newChild The new node to put in the child list.
     * @param \HtmlAgilityPack\HtmlNode $oldChild The node being replaced in the list.
     * @return \HtmlAgilityPack\HtmlNode The node replaced.
     */
    public function ReplaceChild($newChild, $oldChild) {}

    /**
     * Helper method to set the value of an attribute of this node. If the attribute is not found, it will be created automatically.
     * @param string $name The name of the attribute to set. May not be null.
     * @param string $value The value for the attribute.
     * @return \HtmlAgilityPack\HtmlAttribute The corresponding attribute instance.
     */
    public function SetAttributeValue($name, $value) {}

    /**
     * Saves all the children of the node to a string.
     * @return string The saved string.
     */
    public function WriteContentTo() {}

    /**
     * Saves the current node to a string.
     * @return string The saved string.
     */
    public function WriteTo() {}

    /**
     * Sets the parent Html node and properly determines the current node's depth using the parent node's depth.
     * @param \HtmlAgilityPack\HtmlNode $parent
     * @return void
     */
    public function SetParent($parent) {}

    /**
     * Adds one or more classes to this node.
     * @param string $name The node list to add. May not be null.
     * @return void
     */
    public function AddClass($name) {}

    /**
     * Removes the class attribute from the node.
     * @return void
     */
    public function RemoveClass() {}

    /**
     * Replaces the class name oldClass with newClass name.
     * @param string $newClass The new class name.
     * @param string $oldClass The class being replaced.
     * @return void
     */
    public function ReplaceClass($newClass, $oldClass) {}

    /**
     * Check if the node class has the parameter class.
     * @param string $className
     * @return bool True if node class has the parameter class, false if not.
     */
    public function HasClass($className) {}

    /**
     * Fill an object and go through it's properties and fill them too.
     * @param \System\Type $targetType Type of object to want to fill. It should have atleast one property that defined XPath.
     * @param \HtmlAgilityPack\HtmlDocument $htmlDocument If htmlDocument includes data , leave this parameter null. Else pass your specific htmldocument.
     * @return \System\Object Returns an object of type targetType including Encapsulated data.
     */
    public function GetEncapsulatedData($targetType, $htmlDocument = null) {}

    /**
     * Creates a new XPathNavigator object for navigating this HTML node.
     * @return \System\Xml\XPath\XPathNavigator An XPathNavigator object. The XPathNavigator is positioned on the node from which the method was called. It is not positioned on the root of the document.
     */
    public function CreateNavigator() {}

    /**
     * Creates an XPathNavigator using the root of this document.
     * @return \System\Xml\XPath\XPathNavigator
     */
    public function CreateRootNavigator() {}

    /**
     * Selects a list of nodes matching the  expression.
     * @param string $xpath The XPath expression.
     * @return \HtmlAgilityPack\HtmlNodeCollection An  containing a collection of nodes matching the  query, or null if no node matched the XPath expression.
     */
    public function SelectNodes($xpath) {}

    /**
     * Selects the first XmlNode that matches the  expression.
     * @param string $xpath The XPath expression. May not be null.
     * @return \HtmlAgilityPack\HtmlNode The first  that matches the XPath query or a null reference if no matching node was found.
     */
    public function SelectSingleNode($xpath) {}

}
