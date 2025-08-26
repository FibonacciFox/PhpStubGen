<?php
declare(strict_types=1);

namespace Mvp\Xml\Common;

/**
 * Stub generated from .NET type Mvp.Xml.Common.XmlWrappingReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class XmlWrappingReader extends \System\Xml\XmlReader implements \System\Xml\IXmlLineInfo
{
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
    public $CanResolveEntity;

    /**
     * @var int
     */
    public $AttributeCount;

    /**
     * @var string
     */
    public $BaseURI;

    /**
     * @var int
     */
    public $Depth;

    /**
     * @var bool
     */
    public $EOF;

    /**
     * @var bool
     */
    public $HasValue;

    /**
     * @var bool
     */
    public $IsDefault;

    /**
     * @var bool
     */
    public $IsEmptyElement;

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
     * @var \System\Xml\XmlNameTable
     */
    public $NameTable;

    /**
     * @var \System\Xml\XmlNodeType
     */
    public $NodeType;

    /**
     * @var string
     */
    public $Prefix;

    /**
     * @var \System\Char
     */
    public $QuoteChar;

    /**
     * @var \System\Xml\ReadState
     */
    public $ReadState;

    /**
     * @var string
     */
    public $Value;

    /**
     * @var string
     */
    public $XmlLang;

    /**
     * @var \System\Xml\XmlSpace
     */
    public $XmlSpace;

    /**
     * @var int
     */
    public $LineNumber;

    /**
     * @var int
     */
    public $LinePosition;

    /**
     * @method string GetAttribute(string $name)
     * @method string GetAttribute(string $localName, string $namespaceUri)
     * @method bool MoveToAttribute(string $name)
     * @method bool MoveToAttribute(string $localName, string $namespaceUri)
     */
    /**
     * @return bool
     */
    public function Read() {}

    /**
     * @return void
     */
    public function Close() {}

    /**
     * @param int $i
     * @return string
     */
    public function GetAttribute($i) {}

    /**
     * @param string $prefix
     * @return string
     */
    public function LookupNamespace($prefix) {}

    /**
     * @param int $i
     * @return void
     */
    public function MoveToAttribute($i) {}

    /**
     * @return bool
     */
    public function MoveToElement() {}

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
    public function ReadAttributeValue() {}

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
    public function ReadValueChunk($buffer, $index, $count) {}

    /**
     * @return bool
     */
    public function HasLineInfo() {}

    /**
     * @return int
     */
    public function get_LineNumber() {}

    /**
     * @return int
     */
    public function get_LinePosition() {}

}
