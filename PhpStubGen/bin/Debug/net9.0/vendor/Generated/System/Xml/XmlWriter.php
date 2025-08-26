<?php
declare(strict_types=1);

namespace System\Xml;

/**
 * Stub generated from .NET type System.Xml.XmlWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class XmlWriter implements \System\IDisposable, \System\IAsyncDisposable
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
     * @var \System\Xml\XmlSpace
     */
    public $XmlSpace;

    /**
     * @var string
     */
    public $XmlLang;

    /**
     * @method void WriteStartDocument(bool $standalone)
     * @method void WriteStartElement(string $localName, string $ns)
     * @method void WriteStartElement(string $prefix, string $localName, string $ns)
     * @method void WriteAttributeString(string $localName, string $ns, string $value)
     * @method void WriteAttributeString(string $prefix, string $localName, string $ns, string $value)
     * @method void WriteStartAttribute(string $localName, string $ns)
     * @method void WriteStartAttribute(string $prefix, string $localName, string $ns)
     * @method void WriteRaw(array $buffer, int $index, int $count)
     * @method void WriteValue(string $value)
     * @method void WriteValue(bool $value)
     * @method void WriteValue(\System\DateTime $value)
     * @method void WriteValue(\System\DateTimeOffset $value)
     * @method void WriteValue(float $value)
     * @method void WriteValue(float $value)
     * @method void WriteValue(float $value)
     * @method void WriteValue(int $value)
     * @method void WriteValue(int $value)
     * @method void WriteNode(\System\Xml\XPath\XPathNavigator $navigator, bool $defattr)
     * @method void WriteElementString(string $localName, string $ns, string $value)
     * @method void WriteElementString(string $prefix, string $localName, string $ns, string $value)
     * @method \System\Xml\XmlWriter Create(string $outputFileName, \System\Xml\XmlWriterSettings $settings)
     * @method \System\Xml\XmlWriter Create(\System\IO\Stream $output)
     * @method \System\Xml\XmlWriter Create(\System\IO\Stream $output, \System\Xml\XmlWriterSettings $settings)
     * @method \System\Xml\XmlWriter Create(\System\IO\TextWriter $output)
     * @method \System\Xml\XmlWriter Create(\System\IO\TextWriter $output, \System\Xml\XmlWriterSettings $settings)
     * @method \System\Xml\XmlWriter Create(\System\Text\StringBuilder $output)
     * @method \System\Xml\XmlWriter Create(\System\Text\StringBuilder $output, \System\Xml\XmlWriterSettings $settings)
     * @method \System\Xml\XmlWriter Create(\System\Xml\XmlWriter $output)
     * @method \System\Xml\XmlWriter Create(\System\Xml\XmlWriter $output, \System\Xml\XmlWriterSettings $settings)
     * @method \System\Threading\Tasks\Task WriteStartDocumentAsync(bool $standalone)
     * @method \System\Threading\Tasks\Task WriteRawAsync(array $buffer, int $index, int $count)
     * @method \System\Threading\Tasks\Task WriteNodeAsync(\System\Xml\XPath\XPathNavigator $navigator, bool $defattr)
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
     * @param string $localName
     * @return void
     */
    public function WriteStartElement($localName) {}

    /**
     * @return void
     */
    public function WriteEndElement() {}

    /**
     * @return void
     */
    public function WriteFullEndElement() {}

    /**
     * @param string $localName
     * @param string $value
     * @return void
     */
    public function WriteAttributeString($localName, $value) {}

    /**
     * @param string $localName
     * @return void
     */
    public function WriteStartAttribute($localName) {}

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
     * @param string $ns
     * @return string
     */
    public function LookupPrefix($ns) {}

    /**
     * @param string $name
     * @return void
     */
    public function WriteNmToken($name) {}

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
     * @param \System\Object $value
     * @return void
     */
    public function WriteValue($value) {}

    /**
     * @param \System\Xml\XmlReader $reader
     * @param bool $defattr
     * @return void
     */
    public function WriteAttributes($reader, $defattr) {}

    /**
     * @param \System\Xml\XmlReader $reader
     * @param bool $defattr
     * @return void
     */
    public function WriteNode($reader, $defattr) {}

    /**
     * @param string $localName
     * @param string $value
     * @return void
     */
    public function WriteElementString($localName, $value) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param string $outputFileName
     * @return \System\Xml\XmlWriter
     */
    public static function Create($outputFileName) {}

    /**
     * @return \System\Threading\Tasks\Task
     */
    public function WriteStartDocumentAsync() {}

    /**
     * @return \System\Threading\Tasks\Task
     */
    public function WriteEndDocumentAsync() {}

    /**
     * @param string $name
     * @param string $pubid
     * @param string $sysid
     * @param string $subset
     * @return \System\Threading\Tasks\Task
     */
    public function WriteDocTypeAsync($name, $pubid, $sysid, $subset) {}

    /**
     * @param string $prefix
     * @param string $localName
     * @param string $ns
     * @return \System\Threading\Tasks\Task
     */
    public function WriteStartElementAsync($prefix, $localName, $ns) {}

    /**
     * @return \System\Threading\Tasks\Task
     */
    public function WriteEndElementAsync() {}

    /**
     * @return \System\Threading\Tasks\Task
     */
    public function WriteFullEndElementAsync() {}

    /**
     * @param string $prefix
     * @param string $localName
     * @param string $ns
     * @param string $value
     * @return \System\Threading\Tasks\Task
     */
    public function WriteAttributeStringAsync($prefix, $localName, $ns, $value) {}

    /**
     * @param string $text
     * @return \System\Threading\Tasks\Task
     */
    public function WriteCDataAsync($text) {}

    /**
     * @param string $text
     * @return \System\Threading\Tasks\Task
     */
    public function WriteCommentAsync($text) {}

    /**
     * @param string $name
     * @param string $text
     * @return \System\Threading\Tasks\Task
     */
    public function WriteProcessingInstructionAsync($name, $text) {}

    /**
     * @param string $name
     * @return \System\Threading\Tasks\Task
     */
    public function WriteEntityRefAsync($name) {}

    /**
     * @param \System\Char $ch
     * @return \System\Threading\Tasks\Task
     */
    public function WriteCharEntityAsync($ch) {}

    /**
     * @param string $ws
     * @return \System\Threading\Tasks\Task
     */
    public function WriteWhitespaceAsync($ws) {}

    /**
     * @param string $text
     * @return \System\Threading\Tasks\Task
     */
    public function WriteStringAsync($text) {}

    /**
     * @param \System\Char $lowChar
     * @param \System\Char $highChar
     * @return \System\Threading\Tasks\Task
     */
    public function WriteSurrogateCharEntityAsync($lowChar, $highChar) {}

    /**
     * @param array $buffer
     * @param int $index
     * @param int $count
     * @return \System\Threading\Tasks\Task
     */
    public function WriteCharsAsync($buffer, $index, $count) {}

    /**
     * @param string $data
     * @return \System\Threading\Tasks\Task
     */
    public function WriteRawAsync($data) {}

    /**
     * @param array $buffer
     * @param int $index
     * @param int $count
     * @return \System\Threading\Tasks\Task
     */
    public function WriteBase64Async($buffer, $index, $count) {}

    /**
     * @param array $buffer
     * @param int $index
     * @param int $count
     * @return \System\Threading\Tasks\Task
     */
    public function WriteBinHexAsync($buffer, $index, $count) {}

    /**
     * @return \System\Threading\Tasks\Task
     */
    public function FlushAsync() {}

    /**
     * @param string $name
     * @return \System\Threading\Tasks\Task
     */
    public function WriteNmTokenAsync($name) {}

    /**
     * @param string $name
     * @return \System\Threading\Tasks\Task
     */
    public function WriteNameAsync($name) {}

    /**
     * @param string $localName
     * @param string $ns
     * @return \System\Threading\Tasks\Task
     */
    public function WriteQualifiedNameAsync($localName, $ns) {}

    /**
     * @param \System\Xml\XmlReader $reader
     * @param bool $defattr
     * @return \System\Threading\Tasks\Task
     */
    public function WriteAttributesAsync($reader, $defattr) {}

    /**
     * @param \System\Xml\XmlReader $reader
     * @param bool $defattr
     * @return \System\Threading\Tasks\Task
     */
    public function WriteNodeAsync($reader, $defattr) {}

    /**
     * @param string $prefix
     * @param string $localName
     * @param string $ns
     * @param string $value
     * @return \System\Threading\Tasks\Task
     */
    public function WriteElementStringAsync($prefix, $localName, $ns, $value) {}

    /**
     * @return \System\Threading\Tasks\ValueTask
     */
    public function DisposeAsync() {}

}
