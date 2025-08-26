<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigXmlDocument
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Wraps the corresponding  type and also carries the necessary information for reporting file-name and line numbers.
 */
class ConfigXmlDocument extends \System\Xml\XmlDocument implements \System\Configuration\Internal\IConfigErrorInfo
{
    /**
     * @var int
     * Gets the current node line number.
     */
    public $LineNumber;

    /**
     * @var string
     * Gets the configuration file name.
     */
    public $Filename;

    /**
     * Loads the configuration file.
     * @param string $filename The name of the file.
     * @return void
     */
    public function Load($filename) {}

    /**
     * Loads a single configuration element.
     * @param string $filename The name of the file.
     * @param \System\Xml\XmlTextReader $sourceReader The source for the reader.
     * @return void
     */
    public function LoadSingleElement($filename, $sourceReader) {}

    /**
     * Creates a configuration element attribute.
     * @param string $prefix The prefix definition.
     * @param string $localName The name that is used locally.
     * @param string $namespaceUri The URL that is assigned to the namespace.
     * @return \System\Xml\XmlAttribute The  attribute.
     */
    public function CreateAttribute($prefix, $localName, $namespaceUri) {}

    /**
     * Creates a configuration element.
     * @param string $prefix The prefix definition.
     * @param string $localName The name used locally.
     * @param string $namespaceUri The namespace for the URL.
     * @return \System\Xml\XmlElement The  value.
     */
    public function CreateElement($prefix, $localName, $namespaceUri) {}

    /**
     * Create a text node.
     * @param string $text The text to use.
     * @return \System\Xml\XmlText The  value.
     */
    public function CreateTextNode($text) {}

    /**
     * Creates an XML CData section.
     * @param string $data The data to use.
     * @return \System\Xml\XmlCDataSection The  value.
     */
    public function CreateCDataSection($data) {}

    /**
     * Create an XML comment.
     * @param string $data The comment data.
     * @return \System\Xml\XmlComment The  value.
     */
    public function CreateComment($data) {}

    /**
     * Creates white spaces.
     * @param string $data The data to use.
     * @return \System\Xml\XmlSignificantWhitespace The  value.
     */
    public function CreateSignificantWhitespace($data) {}

    /**
     * Creates white space.
     * @param string $data The data to use.
     * @return \System\Xml\XmlWhitespace The  value.
     */
    public function CreateWhitespace($data) {}

    /**
     * @return string
     */
    public function get_Filename() {}

    /**
     * @return int
     */
    public function get_LineNumber() {}

}
