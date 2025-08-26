<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.EncryptedKey
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the  element in XML encryption. This class cannot be inherited.
 */
class EncryptedKey extends \System\Security\Cryptography\Xml\EncryptedType
{
    /**
     * @var string
     * Gets or sets the optional  attribute in XML encryption.
     */
    public $Recipient;

    /**
     * @var string
     * Gets or sets the optional  element in XML encryption.
     */
    public $CarriedKeyName;

    /**
     * @var \System\Security\Cryptography\Xml\ReferenceList
     * Gets or sets the  element in XML encryption.
     */
    public $ReferenceList;

    /**
     * @method void AddReference(\System\Security\Cryptography\Xml\KeyReference $keyReference)
     */
    /**
     * Adds a  element to the  element.
     * @param \System\Security\Cryptography\Xml\DataReference $dataReference A  object to add to the  property.
     * @return void
     */
    public function AddReference($dataReference) {}

    /**
     * Loads the specified XML information into the  element in XML encryption.
     * @param \System\Xml\XmlElement $value An  representing an XML element to use for the  element.
     * @return void
     */
    public function LoadXml($value) {}

    /**
     * Returns the XML representation of the  object.
     * @return \System\Xml\XmlElement An  that represents the  element in XML encryption.
     */
    public function GetXml() {}

}
