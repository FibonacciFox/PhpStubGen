<?php
declare(strict_types=1);

namespace Mvp\Xml\XInclude;

/**
 * Stub generated from .NET type Mvp.Xml.XInclude.XIncludingReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class XIncludingReader extends \System\Xml\XmlReader implements \System\Xml\IXmlLineInfo
{
    /**
     * @var int
     */
    public $AttributeCount;

    /**
     * @var string
     */
    public $BaseURI;

    /**
     * @var bool
     */
    public $HasValue;

    /**
     * @var bool
     */
    public $IsDefault;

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
    public $IsEmptyElement;

    /**
     * @var \System\Xml\ReadState
     */
    public $ReadState;

    /**
     * @var string
     */
    public $XmlLang;

    /**
     * @var \System\Xml\XmlSpace
     */
    public $XmlSpace;

    /**
     * @var string
     */
    public $Value;

    /**
     * @var int
     */
    public $LineNumber;

    /**
     * @var int
     */
    public $LinePosition;

    /**
     * @var \System\Xml\WhitespaceHandling
     */
    public $WhitespaceHandling;

    /**
     * @var \System\Xml\XmlResolver
     */
    public $XmlResolver;

    /**
     * @var \System\Text\Encoding
     */
    public $Encoding;

    /**
     * @var bool
     */
    public $MakeRelativeBaseUri;

    /**
     * @var bool
     */
    public $ExposeTextInclusionsAsCDATA;

    /**
     * @method string GetAttribute(string $name)
     * @method string GetAttribute(string $name, string $namespaceUri)
     * @method bool MoveToAttribute(string $name)
     * @method bool MoveToAttribute(string $name, string $ns)
     */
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
     * @return string
     */
    public function ReadInnerXml() {}

    /**
     * @return string
     */
    public function ReadOuterXml() {}

    /**
     * @return string
     */
    public function ReadString() {}

    /**
     * @return bool
     */
    public function Read() {}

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
