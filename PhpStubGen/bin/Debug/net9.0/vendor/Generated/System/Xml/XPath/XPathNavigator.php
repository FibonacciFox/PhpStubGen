<?php
declare(strict_types=1);

namespace System\Xml\XPath;

/**
 * Stub generated from .NET type System.Xml.XPath.XPathNavigator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class XPathNavigator extends \System\Xml\XPath\XPathItem implements \System\ICloneable, \System\Xml\XPath\IXPathNavigable, \System\Xml\IXmlNamespaceResolver
{
    /**
     * @var bool
     */
    public $IsNode;

    /**
     * @var \System\Xml\Schema\XmlSchemaType
     */
    public $XmlType;

    /**
     * @var \System\Object
     */
    public $TypedValue;

    /**
     * @var \System\Type
     */
    public $ValueType;

    /**
     * @var bool
     */
    public $ValueAsBoolean;

    /**
     * @var \System\DateTime
     */
    public $ValueAsDateTime;

    /**
     * @var float
     */
    public $ValueAsDouble;

    /**
     * @var int
     */
    public $ValueAsInt;

    /**
     * @var int
     */
    public $ValueAsLong;

    /**
     * @var \System\Xml\XmlNameTable
     */
    public $NameTable;

    /**
     * @var \System\Collections\IEqualityComparer
     */
    public static $NavigatorComparer;

    /**
     * @var \System\Xml\XPath\XPathNodeType
     */
    public $NodeType;

    /**
     * @var string
     */
    public $LocalName;

    /**
     * @var string
     */
    public $Name;

    /**
     * @var string
     */
    public $NamespaceURI;

    /**
     * @var string
     */
    public $Prefix;

    /**
     * @var string
     */
    public $BaseURI;

    /**
     * @var bool
     */
    public $IsEmptyElement;

    /**
     * @var string
     */
    public $XmlLang;

    /**
     * @var \System\Object
     */
    public $UnderlyingObject;

    /**
     * @var bool
     */
    public $HasAttributes;

    /**
     * @var bool
     */
    public $HasChildren;

    /**
     * @var \System\Xml\Schema\IXmlSchemaInfo
     */
    public $SchemaInfo;

    /**
     * @var bool
     */
    public $CanEdit;

    /**
     * @var string
     */
    public $OuterXml;

    /**
     * @var string
     */
    public $InnerXml;

    /**
     * @method bool MoveToFirstNamespace(\System\Xml\XPath\XPathNamespaceScope $namespaceScope)
     * @method bool MoveToNextNamespace(\System\Xml\XPath\XPathNamespaceScope $namespaceScope)
     * @method bool MoveToNext(string $localName, string $namespaceURI)
     * @method bool MoveToNext(\System\Xml\XPath\XPathNodeType $type)
     * @method bool MoveToChild(string $localName, string $namespaceURI)
     * @method bool MoveToFollowing(string $localName, string $namespaceURI)
     * @method bool MoveToFollowing(string $localName, string $namespaceURI, \System\Xml\XPath\XPathNavigator $end)
     * @method bool MoveToFollowing(\System\Xml\XPath\XPathNodeType $type, \System\Xml\XPath\XPathNavigator $end)
     * @method \System\Xml\XPath\XPathNavigator SelectSingleNode(string $xpath, \System\Xml\IXmlNamespaceResolver $resolver)
     * @method \System\Xml\XPath\XPathNavigator SelectSingleNode(\System\Xml\XPath\XPathExpression $expression)
     * @method \System\Xml\XPath\XPathNodeIterator Select(string $xpath, \System\Xml\IXmlNamespaceResolver $resolver)
     * @method \System\Xml\XPath\XPathNodeIterator Select(\System\Xml\XPath\XPathExpression $expr)
     * @method \System\Object Evaluate(string $xpath, \System\Xml\IXmlNamespaceResolver $resolver)
     * @method \System\Object Evaluate(\System\Xml\XPath\XPathExpression $expr)
     * @method \System\Object Evaluate(\System\Xml\XPath\XPathExpression $expr, \System\Xml\XPath\XPathNodeIterator $context)
     * @method bool Matches(string $xpath)
     * @method \System\Xml\XPath\XPathNodeIterator SelectChildren(string $name, string $namespaceURI)
     * @method \System\Xml\XPath\XPathNodeIterator SelectAncestors(string $name, string $namespaceURI, bool $matchSelf)
     * @method \System\Xml\XPath\XPathNodeIterator SelectDescendants(string $name, string $namespaceURI, bool $matchSelf)
     * @method void PrependChild(string $newChild)
     * @method void PrependChild(\System\Xml\XmlReader $newChild)
     * @method void PrependChild(\System\Xml\XPath\XPathNavigator $newChild)
     * @method void AppendChild(string $newChild)
     * @method void AppendChild(\System\Xml\XmlReader $newChild)
     * @method void AppendChild(\System\Xml\XPath\XPathNavigator $newChild)
     * @method void InsertAfter(string $newSibling)
     * @method void InsertAfter(\System\Xml\XmlReader $newSibling)
     * @method void InsertAfter(\System\Xml\XPath\XPathNavigator $newSibling)
     * @method void InsertBefore(string $newSibling)
     * @method void InsertBefore(\System\Xml\XmlReader $newSibling)
     * @method void InsertBefore(\System\Xml\XPath\XPathNavigator $newSibling)
     * @method void ReplaceSelf(\System\Xml\XmlReader $newNode)
     * @method void ReplaceSelf(\System\Xml\XPath\XPathNavigator $newNode)
     */
    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param string $value
     * @return void
     */
    public function SetValue($value) {}

    /**
     * @param \System\Object $typedValue
     * @return void
     */
    public function SetTypedValue($typedValue) {}

    /**
     * @param \System\Type $returnType
     * @param \System\Xml\IXmlNamespaceResolver $nsResolver
     * @return \System\Object
     */
    public function ValueAs($returnType, $nsResolver) {}

    /**
     * @return \System\Xml\XPath\XPathNavigator
     */
    public function CreateNavigator() {}

    /**
     * @param string $prefix
     * @return string
     */
    public function LookupNamespace($prefix) {}

    /**
     * @param string $namespaceURI
     * @return string
     */
    public function LookupPrefix($namespaceURI) {}

    /**
     * @return \System\Xml\XPath\XPathNavigator
     */
    public function Clone() {}

    /**
     * @return \System\Xml\XmlReader
     */
    public function ReadSubtree() {}

    /**
     * @param \System\Xml\XmlWriter $writer
     * @return void
     */
    public function WriteSubtree($writer) {}

    /**
     * @param string $localName
     * @param string $namespaceURI
     * @return string
     */
    public function GetAttribute($localName, $namespaceURI) {}

    /**
     * @param string $localName
     * @param string $namespaceURI
     * @return bool
     */
    public function MoveToAttribute($localName, $namespaceURI) {}

    /**
     * @return bool
     */
    public function MoveToFirstAttribute() {}

    /**
     * @return bool
     */
    public function MoveToNextAttribute() {}

    /**
     * @param string $name
     * @return string
     */
    public function GetNamespace($name) {}

    /**
     * @param string $name
     * @return bool
     */
    public function MoveToNamespace($name) {}

    /**
     * @return bool
     */
    public function MoveToFirstNamespace() {}

    /**
     * @return bool
     */
    public function MoveToNextNamespace() {}

    /**
     * @return bool
     */
    public function MoveToNext() {}

    /**
     * @return bool
     */
    public function MoveToPrevious() {}

    /**
     * @return bool
     */
    public function MoveToFirst() {}

    /**
     * @return bool
     */
    public function MoveToFirstChild() {}

    /**
     * @return bool
     */
    public function MoveToParent() {}

    /**
     * @return void
     */
    public function MoveToRoot() {}

    /**
     * @param \System\Xml\XPath\XPathNavigator $other
     * @return bool
     */
    public function MoveTo($other) {}

    /**
     * @param string $id
     * @return bool
     */
    public function MoveToId($id) {}

    /**
     * @param \System\Xml\XPath\XPathNodeType $type
     * @return bool
     */
    public function MoveToChild($type) {}

    /**
     * @param \System\Xml\XPath\XPathNodeType $type
     * @return bool
     */
    public function MoveToFollowing($type) {}

    /**
     * @param \System\Xml\XPath\XPathNavigator $other
     * @return bool
     */
    public function IsSamePosition($other) {}

    /**
     * @param \System\Xml\XPath\XPathNavigator $nav
     * @return bool
     */
    public function IsDescendant($nav) {}

    /**
     * @param \System\Xml\XPath\XPathNavigator $nav
     * @return \System\Xml\XmlNodeOrder
     */
    public function ComparePosition($nav) {}

    /**
     * @param \System\Xml\Schema\XmlSchemaSet $schemas
     * @param \System\Xml\Schema\ValidationEventHandler $validationEventHandler
     * @return bool
     */
    public function CheckValidity($schemas, $validationEventHandler) {}

    /**
     * @param string $xpath
     * @return \System\Xml\XPath\XPathExpression
     */
    public function Compile($xpath) {}

    /**
     * @param string $xpath
     * @return \System\Xml\XPath\XPathNavigator
     */
    public function SelectSingleNode($xpath) {}

    /**
     * @param string $xpath
     * @return \System\Xml\XPath\XPathNodeIterator
     */
    public function Select($xpath) {}

    /**
     * @param string $xpath
     * @return \System\Object
     */
    public function Evaluate($xpath) {}

    /**
     * @param \System\Xml\XPath\XPathExpression $expr
     * @return bool
     */
    public function Matches($expr) {}

    /**
     * @param \System\Xml\XPath\XPathNodeType $type
     * @return \System\Xml\XPath\XPathNodeIterator
     */
    public function SelectChildren($type) {}

    /**
     * @param \System\Xml\XPath\XPathNodeType $type
     * @param bool $matchSelf
     * @return \System\Xml\XPath\XPathNodeIterator
     */
    public function SelectAncestors($type, $matchSelf) {}

    /**
     * @param \System\Xml\XPath\XPathNodeType $type
     * @param bool $matchSelf
     * @return \System\Xml\XPath\XPathNodeIterator
     */
    public function SelectDescendants($type, $matchSelf) {}

    /**
     * @return \System\Xml\XmlWriter
     */
    public function PrependChild() {}

    /**
     * @return \System\Xml\XmlWriter
     */
    public function AppendChild() {}

    /**
     * @return \System\Xml\XmlWriter
     */
    public function InsertAfter() {}

    /**
     * @return \System\Xml\XmlWriter
     */
    public function InsertBefore() {}

    /**
     * @return \System\Xml\XmlWriter
     */
    public function CreateAttributes() {}

    /**
     * @param \System\Xml\XPath\XPathNavigator $lastSiblingToReplace
     * @return \System\Xml\XmlWriter
     */
    public function ReplaceRange($lastSiblingToReplace) {}

    /**
     * @param string $newNode
     * @return void
     */
    public function ReplaceSelf($newNode) {}

    /**
     * @param \System\Xml\XPath\XPathNavigator $lastSiblingToDelete
     * @return void
     */
    public function DeleteRange($lastSiblingToDelete) {}

    /**
     * @return void
     */
    public function DeleteSelf() {}

    /**
     * @param string $prefix
     * @param string $localName
     * @param string $namespaceURI
     * @param string $value
     * @return void
     */
    public function PrependChildElement($prefix, $localName, $namespaceURI, $value) {}

    /**
     * @param string $prefix
     * @param string $localName
     * @param string $namespaceURI
     * @param string $value
     * @return void
     */
    public function AppendChildElement($prefix, $localName, $namespaceURI, $value) {}

    /**
     * @param string $prefix
     * @param string $localName
     * @param string $namespaceURI
     * @param string $value
     * @return void
     */
    public function InsertElementBefore($prefix, $localName, $namespaceURI, $value) {}

    /**
     * @param string $prefix
     * @param string $localName
     * @param string $namespaceURI
     * @param string $value
     * @return void
     */
    public function InsertElementAfter($prefix, $localName, $namespaceURI, $value) {}

    /**
     * @param string $prefix
     * @param string $localName
     * @param string $namespaceURI
     * @param string $value
     * @return void
     */
    public function CreateAttribute($prefix, $localName, $namespaceURI, $value) {}

}
