<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.EncryptedType
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the abstract base class from which the classes  and  derive.
 */
abstract class EncryptedType
{
    /**
     * @var string
     * Gets or sets the  attribute of an  instance in XML encryption.
     */
    public $Id;

    /**
     * @var string
     * Gets or sets the  attribute of an  instance in XML encryption.
     */
    public $Type;

    /**
     * @var string
     * Gets or sets the  attribute of an  instance in XML encryption.
     */
    public $MimeType;

    /**
     * @var string
     * Gets or sets the  attribute of an  instance in XML encryption.
     */
    public $Encoding;

    /**
     * @var \System\Security\Cryptography\Xml\KeyInfo
     * Gets of sets the  element in XML encryption.
     */
    public $KeyInfo;

    /**
     * @var \System\Security\Cryptography\Xml\EncryptionMethod
     * Gets or sets the  element for XML encryption.
     */
    public $EncryptionMethod;

    /**
     * @var \System\Security\Cryptography\Xml\EncryptionPropertyCollection
     * Gets or sets the  element in XML encryption.
     */
    public $EncryptionProperties;

    /**
     * @var \System\Security\Cryptography\Xml\CipherData
     * Gets or sets the  value for an instance of an  class.
     */
    public $CipherData;

    /**
     * Adds an  child element to the  element in the current  object in XML encryption.
     * @param \System\Security\Cryptography\Xml\EncryptionProperty $ep An  object.
     * @return void
     */
    public function AddProperty($ep) {}

    /**
     * Loads XML information into the  element in XML encryption.
     * @param \System\Xml\XmlElement $value An  object representing an XML element to use in the  element.
     * @return void
     */
    public function LoadXml($value) {}

    /**
     * Returns the XML representation of the  object.
     * @return \System\Xml\XmlElement An  object that represents the  element in XML encryption.
     */
    public function GetXml() {}

}
