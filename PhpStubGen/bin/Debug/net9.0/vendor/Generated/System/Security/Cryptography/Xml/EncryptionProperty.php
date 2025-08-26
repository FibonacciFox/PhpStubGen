<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.EncryptionProperty
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the  element used in XML encryption. This class cannot be inherited.
 */
class EncryptionProperty
{
    /**
     * @var string
     * Gets the ID of the current  object.
     */
    public $Id;

    /**
     * @var string
     * Gets the target of the  object.
     */
    public $Target;

    /**
     * @var \System\Xml\XmlElement
     * Gets or sets an  object that represents an  object.
     */
    public $PropertyElement;

    /**
     * Returns an  object that encapsulates an instance of the  class.
     * @return \System\Xml\XmlElement An  object that encapsulates an instance of the  class.
     */
    public function GetXml() {}

    /**
     * Parses the input  and configures the internal state of the  object to match.
     * @param \System\Xml\XmlElement $value An  object to parse.
     * @return void
     */
    public function LoadXml($value) {}

}
