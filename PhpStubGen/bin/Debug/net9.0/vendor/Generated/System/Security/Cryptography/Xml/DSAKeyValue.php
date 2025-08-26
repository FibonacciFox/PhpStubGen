<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.DSAKeyValue
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the  private key of the  element.
 */
class DSAKeyValue extends \System\Security\Cryptography\Xml\KeyInfoClause
{
    /**
     * @var \System\Security\Cryptography\DSA
     * Gets or sets the key value represented by a  object.
     */
    public $Key;

    /**
     * Returns the XML representation of a  element.
     * @return \System\Xml\XmlElement The XML representation of the  element.
     */
    public function GetXml() {}

    /**
     * Loads a  state from an XML element.
     * @param \System\Xml\XmlElement $value The XML element to load the  state from.
     * @return void
     */
    public function LoadXml($value) {}

}
