<?php
declare(strict_types=1);

namespace System\Xml;

/**
 * Stub generated from .NET type System.Xml.XmlDocument
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class XmlDocument extends \System\Xml\XmlNode
{
    /**
     * @var \System\Xml\XmlNodeType
     */
    public $NodeType;

    /**
     * @var \System\Xml\XmlNode
     */
    public $ParentNode;

    /**
     * @var \System\Xml\XmlDocumentType
     */
    public $DocumentType;

    /**
     * @var \System\Xml\XmlImplementation
     */
    public $Implementation;

    /**
     * @var string
     */
    public $Name;

    /**
     * @var string
     */
    public $LocalName;

    /**
     * @var \System\Xml\XmlElement
     */
    public $DocumentElement;

    /**
     * @var \System\Xml\XmlDocument
     */
    public $OwnerDocument;

    /**
     * @var \System\Xml\Schema\XmlSchemaSet
     */
    public $Schemas;

    /**
     * @var \System\Xml\XmlResolver
     */
    public $XmlResolver;

    /**
     * @var \System\Xml\XmlNameTable
     */
    public $NameTable;

    /**
     * @var bool
     */
    public $PreserveWhitespace;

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
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->NodeInserting->add(callable $callback);
     */
    public $NodeInserting;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->NodeInserted->add(callable $callback);
     */
    public $NodeInserted;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->NodeRemoving->add(callable $callback);
     */
    public $NodeRemoving;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->NodeRemoved->add(callable $callback);
     */
    public $NodeRemoved;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->NodeChanging->add(callable $callback);
     */
    public $NodeChanging;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->NodeChanged->add(callable $callback);
     */
    public $NodeChanged;

    /**
     * @method \System\Xml\XmlAttribute CreateAttribute(string $qualifiedName, string $namespaceURI)
     * @method \System\Xml\XmlAttribute CreateAttribute(string $prefix, string $localName, string $namespaceURI)
     * @method \System\Xml\XmlElement CreateElement(string $qualifiedName, string $namespaceURI)
     * @method \System\Xml\XmlElement CreateElement(string $prefix, string $localName, string $namespaceURI)
     * @method \System\Xml\XmlNodeList GetElementsByTagName(string $localName, string $namespaceURI)
     * @method \System\Xml\XmlNode CreateNode(\System\Xml\XmlNodeType $type, string $prefix, string $name, string $namespaceURI)
     * @method \System\Xml\XmlNode CreateNode(\System\Xml\XmlNodeType $type, string $name, string $namespaceURI)
     * @method void Load(\System\IO\Stream $inStream)
     * @method void Load(\System\IO\TextReader $txtReader)
     * @method void Load(\System\Xml\XmlReader $reader)
     * @method void Save(\System\IO\Stream $outStream)
     * @method void Save(\System\IO\TextWriter $writer)
     * @method void Save(\System\Xml\XmlWriter $w)
     * @method void Validate(\System\Xml\Schema\ValidationEventHandler $validationEventHandler, \System\Xml\XmlNode $nodeToValidate)
     */
    /**
     * @param bool $deep
     * @return \System\Xml\XmlNode
     */
    public function CloneNode($deep) {}

    /**
     * @param string $name
     * @return \System\Xml\XmlAttribute
     */
    public function CreateAttribute($name) {}

    /**
     * @param string $data
     * @return \System\Xml\XmlCDataSection
     */
    public function CreateCDataSection($data) {}

    /**
     * @param string $data
     * @return \System\Xml\XmlComment
     */
    public function CreateComment($data) {}

    /**
     * @param string $name
     * @param string $publicId
     * @param string $systemId
     * @param string $internalSubset
     * @return \System\Xml\XmlDocumentType
     */
    public function CreateDocumentType($name, $publicId, $systemId, $internalSubset) {}

    /**
     * @return \System\Xml\XmlDocumentFragment
     */
    public function CreateDocumentFragment() {}

    /**
     * @param string $name
     * @return \System\Xml\XmlElement
     */
    public function CreateElement($name) {}

    /**
     * @param string $name
     * @return \System\Xml\XmlEntityReference
     */
    public function CreateEntityReference($name) {}

    /**
     * @param string $target
     * @param string $data
     * @return \System\Xml\XmlProcessingInstruction
     */
    public function CreateProcessingInstruction($target, $data) {}

    /**
     * @param string $version
     * @param string $encoding
     * @param string $standalone
     * @return \System\Xml\XmlDeclaration
     */
    public function CreateXmlDeclaration($version, $encoding, $standalone) {}

    /**
     * @param string $text
     * @return \System\Xml\XmlText
     */
    public function CreateTextNode($text) {}

    /**
     * @param string $text
     * @return \System\Xml\XmlSignificantWhitespace
     */
    public function CreateSignificantWhitespace($text) {}

    /**
     * @return \System\Xml\XPath\XPathNavigator
     */
    public function CreateNavigator() {}

    /**
     * @param string $text
     * @return \System\Xml\XmlWhitespace
     */
    public function CreateWhitespace($text) {}

    /**
     * @param string $name
     * @return \System\Xml\XmlNodeList
     */
    public function GetElementsByTagName($name) {}

    /**
     * @param string $elementId
     * @return \System\Xml\XmlElement
     */
    public function GetElementById($elementId) {}

    /**
     * @param \System\Xml\XmlNode $node
     * @param bool $deep
     * @return \System\Xml\XmlNode
     */
    public function ImportNode($node, $deep) {}

    /**
     * @param string $nodeTypeString
     * @param string $name
     * @param string $namespaceURI
     * @return \System\Xml\XmlNode
     */
    public function CreateNode($nodeTypeString, $name, $namespaceURI) {}

    /**
     * @param \System\Xml\XmlReader $reader
     * @return \System\Xml\XmlNode
     */
    public function ReadNode($reader) {}

    /**
     * @param string $filename
     * @return void
     */
    public function Load($filename) {}

    /**
     * @param string $xml
     * @return void
     */
    public function LoadXml($xml) {}

    /**
     * @param string $filename
     * @return void
     */
    public function Save($filename) {}

    /**
     * @param \System\Xml\XmlWriter $w
     * @return void
     */
    public function WriteTo($w) {}

    /**
     * @param \System\Xml\XmlWriter $xw
     * @return void
     */
    public function WriteContentTo($xw) {}

    /**
     * @param \System\Xml\Schema\ValidationEventHandler $validationEventHandler
     * @return void
     */
    public function Validate($validationEventHandler) {}

}
