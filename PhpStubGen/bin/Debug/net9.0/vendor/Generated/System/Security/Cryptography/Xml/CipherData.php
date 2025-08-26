<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.CipherData
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the  element in XML encryption. This class cannot be inherited.
 */
class CipherData
{
    /**
     * @var \System\Security\Cryptography\Xml\CipherReference
     * Gets or sets the  element.
     */
    public $CipherReference;

    /**
     * @var array
     * Gets or sets the  element.
     */
    public $CipherValue;

    /**
     * Gets the XML values for the  object.
     * @return \System\Xml\XmlElement A  object that represents the XML information for the  object.
     */
    public function GetXml() {}

    /**
     * Loads XML data from an  into a  object.
     * @param \System\Xml\XmlElement $value An  that represents the XML data to load.
     * @return void
     */
    public function LoadXml($value) {}

}
