<?php
declare(strict_types=1);

namespace System\Xml;

/**
 * Stub generated from .NET type System.Xml.XmlTextWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class XmlTextWriter extends \System\Xml\XmlWriter
{
    /**
     * @var \System\IO\Stream
     */
    public $BaseStream;

    /**
     * @var bool
     */
    public $Namespaces;

    /**
     * @var \System\Xml\Formatting
     */
    public $Formatting;

    /**
     * @var int
     */
    public $Indentation;

    /**
     * @var \System\Char
     */
    public $IndentChar;

    /**
     * @var \System\Char
     */
    public $QuoteChar;

    /**
     * @var \System\Xml\WriteState
     */
    public $WriteState;

    /**
     * @var \System\Xml\XmlSpace
     */
    public $XmlSpace;

    /**
     * @var string
     */
    public $XmlLang;

    /**
     * @method void WriteStartDocument(bool $standalone)
     * @method void WriteRaw(array $buffer, int $index, int $count)
     */
    /**
     * @return void
     */
    public function WriteStartDocument() {}

    /**
     * @return void
     */
    public function WriteEndDocument() {}

    /**
     * @param string $name
     * @param string $pubid
     * @param string $sysid
     * @param string $subset
     * @return void
     */
    public function WriteDocType($name, $pubid, $sysid, $subset) {}

    /**
     * @param string $prefix
     * @param string $localName
     * @param string $ns
     * @return void
     */
    public function WriteStartElement($prefix, $localName, $ns) {}

    /**
     * @return void
     */
    public function WriteEndElement() {}

    /**
     * @return void
     */
    public function WriteFullEndElement() {}

    /**
     * @param string $prefix
     * @param string $localName
     * @param string $ns
     * @return void
     */
    public function WriteStartAttribute($prefix, $localName, $ns) {}

    /**
     * @return void
     */
    public function WriteEndAttribute() {}

    /**
     * @param string $text
     * @return void
     */
    public function WriteCData($text) {}

    /**
     * @param string $text
     * @return void
     */
    public function WriteComment($text) {}

    /**
     * @param string $name
     * @param string $text
     * @return void
     */
    public function WriteProcessingInstruction($name, $text) {}

    /**
     * @param string $name
     * @return void
     */
    public function WriteEntityRef($name) {}

    /**
     * @param \System\Char $ch
     * @return void
     */
    public function WriteCharEntity($ch) {}

    /**
     * @param string $ws
     * @return void
     */
    public function WriteWhitespace($ws) {}

    /**
     * @param string $text
     * @return void
     */
    public function WriteString($text) {}

    /**
     * @param \System\Char $lowChar
     * @param \System\Char $highChar
     * @return void
     */
    public function WriteSurrogateCharEntity($lowChar, $highChar) {}

    /**
     * @param array $buffer
     * @param int $index
     * @param int $count
     * @return void
     */
    public function WriteChars($buffer, $index, $count) {}

    /**
     * @param string $data
     * @return void
     */
    public function WriteRaw($data) {}

    /**
     * @param array $buffer
     * @param int $index
     * @param int $count
     * @return void
     */
    public function WriteBase64($buffer, $index, $count) {}

    /**
     * @param array $buffer
     * @param int $index
     * @param int $count
     * @return void
     */
    public function WriteBinHex($buffer, $index, $count) {}

    /**
     * @return void
     */
    public function Close() {}

    /**
     * @return void
     */
    public function Flush() {}

    /**
     * @param string $name
     * @return void
     */
    public function WriteName($name) {}

    /**
     * @param string $localName
     * @param string $ns
     * @return void
     */
    public function WriteQualifiedName($localName, $ns) {}

    /**
     * @param string $ns
     * @return string
     */
    public function LookupPrefix($ns) {}

    /**
     * @param string $name
     * @return void
     */
    public function WriteNmToken($name) {}

}
