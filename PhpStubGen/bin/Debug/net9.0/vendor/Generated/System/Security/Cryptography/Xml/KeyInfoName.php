<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.KeyInfoName
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a  subelement of an XMLDSIG or XML Encryption  element.
 */
class KeyInfoName extends \System\Security\Cryptography\Xml\KeyInfoClause
{
    /**
     * @var string
     * Gets or sets the string identifier contained within a  element.
     */
    public $Value;

    /**
     * Returns an XML representation of the  object.
     * @return \System\Xml\XmlElement An XML representation of the  object.
     */
    public function GetXml() {}

    /**
     * Parses the input  object and configures the internal state of the  object to match.
     * @param \System\Xml\XmlElement $value The  object that specifies the state of the  object.
     * @return void
     */
    public function LoadXml($value) {}

}
