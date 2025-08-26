<?php
declare(strict_types=1);

namespace System\Xml;

/**
 * Stub generated from .NET type System.Xml.XmlNode
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class XmlNode implements \System\ICloneable, \System\Collections\IEnumerable, \System\Xml\XPath\IXPathNavigable
{
    /**
     * @var string
     */
    public $Name;

    /**
     * @var string
     */
    public $Value;

    /**
     * @var \System\Xml\XmlNodeType
     */
    public $NodeType;

    /**
     * @var \System\Xml\XmlNode
     */
    public $ParentNode;

    /**
     * @var \System\Xml\XmlNodeList
     */
    public $ChildNodes;

    /**
     * @var \System\Xml\XmlNode
     */
    public $PreviousSibling;

    /**
     * @var \System\Xml\XmlNode
     */
    public $NextSibling;

    /**
     * @var \System\Xml\XmlAttributeCollection
     */
    public $Attributes;

    /**
     * @var \System\Xml\XmlDocument
     */
    public $OwnerDocument;

    /**
     * @var \System\Xml\XmlNode
     */
    public $FirstChild;

    /**
     * @var \System\Xml\XmlNode
     */
    public $LastChild;

    /**
     * @var bool
     */
    public $HasChildNodes;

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
    public $LocalName;

    /**
     * @var bool
     */
    public $IsReadOnly;

    /**
     * @var string
     */
    public $InnerText;

    /**
     * @var string
     */
    public $OuterXml;

    /**
     * @var string
     */
    public $InnerXml;

    /**
     * @var \System\Xml\Schema\IXmlSchemaInfo
     */
    public $SchemaInfo;

    /**
     * @var string
     */
    public $BaseURI;

    /**
     * @var \System\Xml\XmlNode
     */
    public $PreviousText;

    /**
     * @method \System\Xml\XmlNode SelectSingleNode(string $xpath, \System\Xml\XmlNamespaceManager $nsmgr)
     * @method \System\Xml\XmlNodeList SelectNodes(string $xpath, \System\Xml\XmlNamespaceManager $nsmgr)
     */
    /**
     * @return \System\Xml\XPath\XPathNavigator
     */
    public function CreateNavigator() {}

    /**
     * @param string $xpath
     * @return \System\Xml\XmlNode
     */
    public function SelectSingleNode($xpath) {}

    /**
     * @param string $xpath
     * @return \System\Xml\XmlNodeList
     */
    public function SelectNodes($xpath) {}

    /**
     * @param \System\Xml\XmlNode $newChild
     * @param \System\Xml\XmlNode $refChild
     * @return \System\Xml\XmlNode
     */
    public function InsertBefore($newChild, $refChild) {}

    /**
     * @param \System\Xml\XmlNode $newChild
     * @param \System\Xml\XmlNode $refChild
     * @return \System\Xml\XmlNode
     */
    public function InsertAfter($newChild, $refChild) {}

    /**
     * @param \System\Xml\XmlNode $newChild
     * @param \System\Xml\XmlNode $oldChild
     * @return \System\Xml\XmlNode
     */
    public function ReplaceChild($newChild, $oldChild) {}

    /**
     * @param \System\Xml\XmlNode $oldChild
     * @return \System\Xml\XmlNode
     */
    public function RemoveChild($oldChild) {}

    /**
     * @param \System\Xml\XmlNode $newChild
     * @return \System\Xml\XmlNode
     */
    public function PrependChild($newChild) {}

    /**
     * @param \System\Xml\XmlNode $newChild
     * @return \System\Xml\XmlNode
     */
    public function AppendChild($newChild) {}

    /**
     * @param bool $deep
     * @return \System\Xml\XmlNode
     */
    public function CloneNode($deep) {}

    /**
     * @return void
     */
    public function Normalize() {}

    /**
     * @param string $feature
     * @param string $version
     * @return bool
     */
    public function Supports($feature, $version) {}

    /**
     * @return \System\Xml\XmlNode
     */
    public function Clone() {}

    /**
     * @return \System\Collections\IEnumerator
     */
    public function GetEnumerator() {}

    /**
     * @param \System\Xml\XmlWriter $w
     * @return void
     */
    public function WriteTo($w) {}

    /**
     * @param \System\Xml\XmlWriter $w
     * @return void
     */
    public function WriteContentTo($w) {}

    /**
     * @return void
     */
    public function RemoveAll() {}

    /**
     * @param string $prefix
     * @return string
     */
    public function GetNamespaceOfPrefix($prefix) {}

    /**
     * @param string $namespaceURI
     * @return string
     */
    public function GetPrefixOfNamespace($namespaceURI) {}

}
