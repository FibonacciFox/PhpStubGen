<?php
declare(strict_types=1);

namespace Mvp\Xml\Common;

/**
 * Stub generated from .NET type Mvp.Xml.Common.XmlWrappingWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class XmlWrappingWriter extends \System\Xml\XmlWriter
{
    /**
     * @var \System\Xml\XmlWriterSettings
     */
    public $Settings;

    /**
     * @var \System\Xml\WriteState
     */
    public $WriteState;

    /**
     * @var string
     */
    public $XmlLang;

    /**
     * @var \System\Xml\XmlSpace
     */
    public $XmlSpace;

    /**
     * @method void WriteRaw(array $buffer, int $index, int $count)
     * @method void WriteStartDocument(bool $standalone)
     * @method void WriteValue(\System\DateTime $value)
     * @method void WriteValue(float $value)
     * @method void WriteValue(float $value)
     * @method void WriteValue(int $value)
     * @method void WriteValue(int $value)
     * @method void WriteValue(\System\Object $value)
     * @method void WriteValue(float $value)
     * @method void WriteValue(string $value)
     */
    /**
     * @return void
     */
    public function Close() {}

    /**
     * @return void
     */
    public function Flush() {}

    /**
     * @param string $ns
     * @return string
     */
    public function LookupPrefix($ns) {}

    /**
     * @param array $buffer
     * @param int $index
     * @param int $count
     * @return void
     */
    public function WriteBase64($buffer, $index, $count) {}

    /**
     * @param string $text
     * @return void
     */
    public function WriteCData($text) {}

    /**
     * @param \System\Char $ch
     * @return void
     */
    public function WriteCharEntity($ch) {}

    /**
     * @param array $buffer
     * @param int $index
     * @param int $count
     * @return void
     */
    public function WriteChars($buffer, $index, $count) {}

    /**
     * @param string $text
     * @return void
     */
    public function WriteComment($text) {}

    /**
     * @param string $name
     * @param string $pubid
     * @param string $sysid
     * @param string $subset
     * @return void
     */
    public function WriteDocType($name, $pubid, $sysid, $subset) {}

    /**
     * @return void
     */
    public function WriteEndAttribute() {}

    /**
     * @return void
     */
    public function WriteEndDocument() {}

    /**
     * @return void
     */
    public function WriteEndElement() {}

    /**
     * @param string $name
     * @return void
     */
    public function WriteEntityRef($name) {}

    /**
     * @return void
     */
    public function WriteFullEndElement() {}

    /**
     * @param string $name
     * @param string $text
     * @return void
     */
    public function WriteProcessingInstruction($name, $text) {}

    /**
     * @param string $data
     * @return void
     */
    public function WriteRaw($data) {}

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
    public function WriteStartDocument() {}

    /**
     * @param string $prefix
     * @param string $localName
     * @param string $ns
     * @return void
     */
    public function WriteStartElement($prefix, $localName, $ns) {}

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
     * @param bool $value
     * @return void
     */
    public function WriteValue($value) {}

    /**
     * @param string $ws
     * @return void
     */
    public function WriteWhitespace($ws) {}

}
