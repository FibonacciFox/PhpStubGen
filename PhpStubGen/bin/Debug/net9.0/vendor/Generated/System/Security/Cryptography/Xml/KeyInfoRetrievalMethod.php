<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.KeyInfoRetrievalMethod
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * References  objects stored at a different location when using XMLDSIG or XML encryption.
 */
class KeyInfoRetrievalMethod extends \System\Security\Cryptography\Xml\KeyInfoClause
{
    /**
     * @var string
     * Gets or sets the Uniform Resource Identifier (URI) of the  object.
     */
    public $Uri;

    /**
     * @var string
     * Gets or sets a Uniform Resource Identifier (URI) that describes the type of data to be retrieved.
     */
    public $Type;

    /**
     * Returns the XML representation of the  object.
     * @return \System\Xml\XmlElement The XML representation of the  object.
     */
    public function GetXml() {}

    /**
     * Parses the input  object and configures the internal state of the  object to match.
     * @param \System\Xml\XmlElement $value The XML element that specifies the state of the  object.
     * @return void
     */
    public function LoadXml($value) {}

}
