<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.RSAKeyValue
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the <> element of an XML signature.
 */
class RSAKeyValue extends \System\Security\Cryptography\Xml\KeyInfoClause
{
    /**
     * @var \System\Security\Cryptography\RSA
     * Gets or sets the instance of  that holds the public key.
     */
    public $Key;

    /**
     * Returns the XML representation of the  key clause.
     * @return \System\Xml\XmlElement The XML representation of the  key clause.
     */
    public function GetXml() {}

    /**
     * Loads an  key clause from an XML element.
     * @param \System\Xml\XmlElement $value The XML element from which to load the  key clause.
     * @return void
     */
    public function LoadXml($value) {}

}
