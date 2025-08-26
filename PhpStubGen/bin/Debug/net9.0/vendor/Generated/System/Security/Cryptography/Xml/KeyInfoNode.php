<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.KeyInfoNode
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Handles  subelements that do not have specific implementations or handlers registered on the machine.
 */
class KeyInfoNode extends \System\Security\Cryptography\Xml\KeyInfoClause
{
    /**
     * @var \System\Xml\XmlElement
     * Gets or sets the XML content of the current .
     */
    public $Value;

    /**
     * Returns an XML representation of the .
     * @return \System\Xml\XmlElement An XML representation of the .
     */
    public function GetXml() {}

    /**
     * Parses the input  and configures the internal state of the  to match.
     * @param \System\Xml\XmlElement $value The  that specifies the state of the .
     * @return void
     */
    public function LoadXml($value) {}

}
