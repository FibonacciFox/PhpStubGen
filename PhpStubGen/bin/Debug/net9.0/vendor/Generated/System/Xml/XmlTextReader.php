<?php
declare(strict_types=1);

namespace System\Xml;

/**
 * Stub generated from .NET type System.Xml.XmlTextReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class XmlTextReader extends \System\Xml\XmlReader implements \System\Xml\IXmlLineInfo, \System\Xml\IXmlNamespaceResolver
{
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
     * @var int
     */
    public $LineNumber;

    /**
     * @var int
     */
    public $LinePosition;

    /**
     * @var bool
     */
    public $Namespaces;

    /**
     * @var bool
     */
    public $Normalization;

    /**
     * @var \System\Text\Encoding
     */
    public $Encoding;

    /**
     * @var \System\Xml\WhitespaceHandling
     */
    public $WhitespaceHandling;

    /**
     * @var bool
     */
    public $ProhibitDtd;

    /**
     * @var \System\Xml\DtdProcessing
     */
    public $DtdProcessing;

    /**
     * @var \System\Xml\EntityHandling
     */
    public $EntityHandling;

    /**
     * @var \System\Xml\XmlResolver
     */
    public $XmlResolver;

    /**
     * @method string GetAttribute(string $localName, string $namespaceURI)
     * @method string GetAttribute(int $i)
     * @method bool MoveToAttribute(string $localName, string $namespaceURI)
     * @method void MoveToAttribute(int $i)
     */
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
     * @return string
     */
    public function ReadString() {}

    /**
     * @return bool
     */
    public function HasLineInfo() {}

    /**
     * @return void
     */
    public function ResetState() {}

    /**
     * @return \System\IO\TextReader
     */
    public function GetRemainder() {}

    /**
     * @param array $buffer
     * @param int $index
     * @param int $count
     * @return int
     */
    public function ReadChars($buffer, $index, $count) {}

    /**
     * @param array $array
     * @param int $offset
     * @param int $len
     * @return int
     */
    public function ReadBase64($array, $offset, $len) {}

    /**
     * @param array $array
     * @param int $offset
     * @param int $len
     * @return int
     */
    public function ReadBinHex($array, $offset, $len) {}

    /**
     * @return int
     */
    public function get_LineNumber() {}

    /**
     * @return int
     */
    public function get_LinePosition() {}

    /**
     * @param string $namespaceName
     * @return string
     */
    public function LookupPrefix($namespaceName) {}

}
