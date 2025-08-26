<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.KeyInfoEncryptedKey
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Wraps the  class, it to be placed as a subelement of the  class.
 */
class KeyInfoEncryptedKey extends \System\Security\Cryptography\Xml\KeyInfoClause
{
    /**
     * @var \System\Security\Cryptography\Xml\EncryptedKey
     * Gets or sets an  object that encapsulates an encrypted key.
     */
    public $EncryptedKey;

    /**
     * Returns an XML representation of a  object.
     * @return \System\Xml\XmlElement An XML representation of a  object.
     */
    public function GetXml() {}

    /**
     * Parses the input  object and configures the internal state of the  object to match.
     * @param \System\Xml\XmlElement $value The  object that specifies the state of the  object.
     * @return void
     */
    public function LoadXml($value) {}

}
