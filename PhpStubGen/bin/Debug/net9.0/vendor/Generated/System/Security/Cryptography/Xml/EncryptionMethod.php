<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.EncryptionMethod
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates the encryption algorithm used for XML encryption.
 */
class EncryptionMethod
{
    /**
     * @var int
     * Gets or sets the algorithm key size used for XML encryption.
     */
    public $KeySize;

    /**
     * @var string
     * Gets or sets a Uniform Resource Identifier (URI) that describes the algorithm to use for XML encryption.
     */
    public $KeyAlgorithm;

    /**
     * Returns an  object that encapsulates an instance of the  class.
     * @return \System\Xml\XmlElement An  object that encapsulates an instance of the  class.
     */
    public function GetXml() {}

    /**
     * Parses the specified  object and configures the internal state of the  object to match.
     * @param \System\Xml\XmlElement $value An  object to parse.
     * @return void
     */
    public function LoadXml($value) {}

}
