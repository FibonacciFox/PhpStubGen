<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.KeyInfoClause
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the abstract base class from which all implementations of  subelements inherit.
 */
abstract class KeyInfoClause
{
    /**
     * When overridden in a derived class, returns an XML representation of the .
     * @return \System\Xml\XmlElement An XML representation of the .
     */
    public function GetXml() {}

    /**
     * When overridden in a derived class, parses the input  and configures the internal state of the  to match.
     * @param \System\Xml\XmlElement $element The  that specifies the state of the .
     * @return void
     */
    public function LoadXml($element) {}

}
