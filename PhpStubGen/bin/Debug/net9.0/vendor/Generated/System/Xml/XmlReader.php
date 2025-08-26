<?php
declare(strict_types=1);

namespace System\Xml;

/**
 * Stub generated from .NET type System.Xml.XmlReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class XmlReader implements \System\IDisposable
{
    /**
     * @var \System\Xml\XmlReaderSettings
     */
    public $Settings;

    /**
     * @var \System\Xml\XmlNodeType
     */
    public $NodeType;

    /**
     * @var string
     */
    public $Name;

    /**
     * @var string
     */
    public $LocalName;

    /**
     * @var string
     */
    public $NamespaceURI;

    /**
     * @var string
     */
    public $Prefix;

    /**
     * @var bool
     */
    public $HasValue;

    /**
     * @var string
     */
    public $Value;

    /**
     * @var int
     */
    public $Depth;

    /**
     * @var string
     */
    public $BaseURI;

    /**
     * @var bool
     */
    public $IsEmptyElement;

    /**
     * @var bool
     */
    public $IsDefault;

    /**
     * @var \System\Char
     */
    public $QuoteChar;

    /**
     * @var \System\Xml\XmlSpace
     */
    public $XmlSpace;

    /**
     * @var string
     */
    public $XmlLang;

    /**
     * @var \System\Xml\Schema\IXmlSchemaInfo
     */
    public $SchemaInfo;

    /**
     * @var \System\Type
     */
    public $ValueType;

    /**
     * @var int
     */
    public $AttributeCount;

    /**
     * @var bool
     */
    public $EOF;

    /**
     * @var \System\Xml\ReadState
     */
    public $ReadState;

    /**
     * @var \System\Xml\XmlNameTable
     */
    public $NameTable;

    /**
     * @var bool
     */
    public $CanResolveEntity;

    /**
     * @var bool
     */
    public $CanReadBinaryContent;

    /**
     * @var bool
     */
    public $CanReadValueChunk;

    /**
     * @var bool
     */
    public $HasAttributes;

    /**
     * @method \System\Object ReadElementContentAsObject(string $localName, string $namespaceURI)
     * @method bool ReadElementContentAsBoolean(string $localName, string $namespaceURI)
     * @method \System\DateTime ReadElementContentAsDateTime(string $localName, string $namespaceURI)
     * @method float ReadElementContentAsDouble(string $localName, string $namespaceURI)
     * @method float ReadElementContentAsFloat(string $localName, string $namespaceURI)
     * @method float ReadElementContentAsDecimal(string $localName, string $namespaceURI)
     * @method int ReadElementContentAsInt(string $localName, string $namespaceURI)
     * @method int ReadElementContentAsLong(string $localName, string $namespaceURI)
     * @method string ReadElementContentAsString(string $localName, string $namespaceURI)
     * @method \System\Object ReadElementContentAs(\System\Type $returnType, \System\Xml\IXmlNamespaceResolver $namespaceResolver, string $localName, string $namespaceURI)
     * @method string GetAttribute(string $name, string $namespaceURI)
     * @method string GetAttribute(int $i)
     * @method bool MoveToAttribute(string $name, string $ns)
     * @method void MoveToAttribute(int $i)
     * @method void ReadStartElement(string $name)
     * @method void ReadStartElement(string $localname, string $ns)
     * @method string ReadElementString(string $name)
     * @method string ReadElementString(string $localname, string $ns)
     * @method bool IsStartElement(string $name)
     * @method bool IsStartElement(string $localname, string $ns)
     * @method bool ReadToFollowing(string $localName, string $namespaceURI)
     * @method bool ReadToDescendant(string $localName, string $namespaceURI)
     * @method bool ReadToNextSibling(string $localName, string $namespaceURI)
     * @method \System\Xml\XmlReader Create(string $inputUri, \System\Xml\XmlReaderSettings $settings)
     * @method \System\Xml\XmlReader Create(string $inputUri, \System\Xml\XmlReaderSettings $settings, \System\Xml\XmlParserContext $inputContext)
     * @method \System\Xml\XmlReader Create(\System\IO\Stream $input)
     * @method \System\Xml\XmlReader Create(\System\IO\Stream $input, \System\Xml\XmlReaderSettings $settings)
     * @method \System\Xml\XmlReader Create(\System\IO\Stream $input, \System\Xml\XmlReaderSettings $settings, string $baseUri)
     * @method \System\Xml\XmlReader Create(\System\IO\Stream $input, \System\Xml\XmlReaderSettings $settings, \System\Xml\XmlParserContext $inputContext)
     * @method \System\Xml\XmlReader Create(\System\IO\TextReader $input)
     * @method \System\Xml\XmlReader Create(\System\IO\TextReader $input, \System\Xml\XmlReaderSettings $settings)
     * @method \System\Xml\XmlReader Create(\System\IO\TextReader $input, \System\Xml\XmlReaderSettings $settings, string $baseUri)
     * @method \System\Xml\XmlReader Create(\System\IO\TextReader $input, \System\Xml\XmlReaderSettings $settings, \System\Xml\XmlParserContext $inputContext)
     * @method \System\Xml\XmlReader Create(\System\Xml\XmlReader $reader, \System\Xml\XmlReaderSettings $settings)
     */
    /**
     * @return \System\Object
     */
    public function ReadContentAsObject() {}

    /**
     * @return bool
     */
    public function ReadContentAsBoolean() {}

    /**
     * @return \System\DateTime
     */
    public function ReadContentAsDateTime() {}

    /**
     * @return \System\DateTimeOffset
     */
    public function ReadContentAsDateTimeOffset() {}

    /**
     * @return float
     */
    public function ReadContentAsDouble() {}

    /**
     * @return float
     */
    public function ReadContentAsFloat() {}

    /**
     * @return float
     */
    public function ReadContentAsDecimal() {}

    /**
     * @return int
     */
    public function ReadContentAsInt() {}

    /**
     * @return int
     */
    public function ReadContentAsLong() {}

    /**
     * @return string
     */
    public function ReadContentAsString() {}

    /**
     * @param \System\Type $returnType
     * @param \System\Xml\IXmlNamespaceResolver $namespaceResolver
     * @return \System\Object
     */
    public function ReadContentAs($returnType, $namespaceResolver) {}

    /**
     * @return \System\Object
     */
    public function ReadElementContentAsObject() {}

    /**
     * @return bool
     */
    public function ReadElementContentAsBoolean() {}

    /**
     * @return \System\DateTime
     */
    public function ReadElementContentAsDateTime() {}

    /**
     * @return float
     */
    public function ReadElementContentAsDouble() {}

    /**
     * @return float
     */
    public function ReadElementContentAsFloat() {}

    /**
     * @return float
     */
    public function ReadElementContentAsDecimal() {}

    /**
     * @return int
     */
    public function ReadElementContentAsInt() {}

    /**
     * @return int
     */
    public function ReadElementContentAsLong() {}

    /**
     * @return string
     */
    public function ReadElementContentAsString() {}

    /**
     * @param \System\Type $returnType
     * @param \System\Xml\IXmlNamespaceResolver $namespaceResolver
     * @return \System\Object
     */
    public function ReadElementContentAs($returnType, $namespaceResolver) {}

    /**
     * @param string $name
     * @return string
     */
    public function GetAttribute($name) {}

    /**
     * @param string $name
     * @return bool
     */
    public function MoveToAttribute($name) {}

    /**
     * @return bool
     */
    public function MoveToFirstAttribute() {}

    /**
     * @return bool
     */
    public function MoveToNextAttribute() {}

    /**
     * @return bool
     */
    public function MoveToElement() {}

    /**
     * @return bool
     */
    public function ReadAttributeValue() {}

    /**
     * @return bool
     */
    public function Read() {}

    /**
     * @return void
     */
    public function Close() {}

    /**
     * @return void
     */
    public function Skip() {}

    /**
     * @param string $prefix
     * @return string
     */
    public function LookupNamespace($prefix) {}

    /**
     * @return void
     */
    public function ResolveEntity() {}

    /**
     * @param array $buffer
     * @param int $index
     * @param int $count
     * @return int
     */
    public function ReadContentAsBase64($buffer, $index, $count) {}

    /**
     * @param array $buffer
     * @param int $index
     * @param int $count
     * @return int
     */
    public function ReadElementContentAsBase64($buffer, $index, $count) {}

    /**
     * @param array $buffer
     * @param int $index
     * @param int $count
     * @return int
     */
    public function ReadContentAsBinHex($buffer, $index, $count) {}

    /**
     * @param array $buffer
     * @param int $index
     * @param int $count
     * @return int
     */
    public function ReadElementContentAsBinHex($buffer, $index, $count) {}

    /**
     * @param array $buffer
     * @param int $index
     * @param int $count
     * @return int
     */
    public function ReadValueChunk($buffer, $index, $count) {}

    /**
     * @return string
     */
    public function ReadString() {}

    /**
     * @return \System\Xml\XmlNodeType
     */
    public function MoveToContent() {}

    /**
     * @return void
     */
    public function ReadStartElement() {}

    /**
     * @return string
     */
    public function ReadElementString() {}

    /**
     * @return void
     */
    public function ReadEndElement() {}

    /**
     * @return bool
     */
    public function IsStartElement() {}

    /**
     * @param string $name
     * @return bool
     */
    public function ReadToFollowing($name) {}

    /**
     * @param string $name
     * @return bool
     */
    public function ReadToDescendant($name) {}

    /**
     * @param string $name
     * @return bool
     */
    public function ReadToNextSibling($name) {}

    /**
     * @param string $str
     * @return bool
     */
    public static function IsName($str) {}

    /**
     * @param string $str
     * @return bool
     */
    public static function IsNameToken($str) {}

    /**
     * @return string
     */
    public function ReadInnerXml() {}

    /**
     * @return string
     */
    public function ReadOuterXml() {}

    /**
     * @return \System\Xml\XmlReader
     */
    public function ReadSubtree() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param string $inputUri
     * @return \System\Xml\XmlReader
     */
    public static function Create($inputUri) {}

    /**
     * @return \System\Threading\Tasks\Task
     */
    public function SkipAsync() {}

}
