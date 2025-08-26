<?php
declare(strict_types=1);

namespace Mvp\Xml\Common\XPath;

/**
 * Stub generated from .NET type Mvp.Xml.Common.XPath.XPathIteratorReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class XPathIteratorReader extends \System\Xml\XmlTextReader implements \System\Xml\Serialization\IXmlSerializable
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
     * @method string GetAttribute(string $name, string $ns)
     * @method string GetAttribute(int $i)
     * @method bool MoveToAttribute(string $name, string $ns)
     * @method void MoveToAttribute(int $i)
     */
    /**
     * @return void
     */
    public function Close() {}

    /**
     * @param string $name
     * @return string
     */
    public function GetAttribute($name) {}

    /**
     * @param string $prefix
     * @return string
     */
    public function LookupNamespace($prefix) {}

    /**
     * @param string $name
     * @return bool
     */
    public function MoveToAttribute($name) {}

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
    public function Read() {}

    /**
     * @return bool
     */
    public function ReadAttributeValue() {}

    /**
     * @return string
     */
    public function ReadInnerXml() {}

    /**
     * @return string
     */
    public function ReadOuterXml() {}

    /**
     * @return void
     */
    public function ResolveEntity() {}

    /**
     * @param \System\Xml\XmlWriter $writer
     * @return void
     */
    public function WriteXml($writer) {}

    /**
     * @return \System\Xml\Schema\XmlSchema
     */
    public function GetSchema() {}

    /**
     * @param \System\Xml\XmlReader $reader
     * @return void
     */
    public function ReadXml($reader) {}

}
