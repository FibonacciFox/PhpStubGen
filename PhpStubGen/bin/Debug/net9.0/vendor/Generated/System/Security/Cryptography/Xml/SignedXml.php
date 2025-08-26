<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.SignedXml
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a wrapper on a core XML signature object to facilitate creating XML signatures.
 */
class SignedXml
{
    /**
     * @var string
     * Gets or sets the name of the installed key to be used for signing the  object.
     */
    public $SigningKeyName;

    /**
     * @var \System\Xml\XmlResolver
     * Sets the current  object.
     */
    public $Resolver;

    /**
     * @var \System\Security\Cryptography\AsymmetricAlgorithm
     * Gets or sets the asymmetric algorithm key used for signing a  object.
     */
    public $SigningKey;

    /**
     * @var \System\Security\Cryptography\Xml\EncryptedXml
     * Gets or sets an  object that defines the XML encryption processing rules.
     */
    public $EncryptedXml;

    /**
     * @var \System\Security\Cryptography\Xml\Signature
     * Gets the  object of the current  object.
     */
    public $Signature;

    /**
     * @var \System\Security\Cryptography\Xml\SignedInfo
     * Gets the  object of the current  object.
     */
    public $SignedInfo;

    /**
     * @var string
     * Gets the signature method of the current  object.
     */
    public $SignatureMethod;

    /**
     * @var string
     * Gets the length of the signature for the current  object.
     */
    public $SignatureLength;

    /**
     * @var array
     * Gets the signature value of the current  object.
     */
    public $SignatureValue;

    /**
     * @var \System\Security\Cryptography\Xml\KeyInfo
     * Gets or sets the  object of the current  object.
     */
    public $KeyInfo;

    /**
     * @method bool CheckSignature(\System\Security\Cryptography\AsymmetricAlgorithm $key)
     * @method bool CheckSignature(\System\Security\Cryptography\KeyedHashAlgorithm $macAlg)
     * @method bool CheckSignature(\System\Security\Cryptography\X509Certificates\X509Certificate2 $certificate, bool $verifySignatureOnly)
     * @method void ComputeSignature(\System\Security\Cryptography\KeyedHashAlgorithm $macAlg)
     */
    /**
     * Returns the XML representation of a  object.
     * @return \System\Xml\XmlElement The XML representation of the  object.
     */
    public function GetXml() {}

    /**
     * Loads a  state from an XML element.
     * @param \System\Xml\XmlElement $value The XML element to load the  state from.
     * @return void
     */
    public function LoadXml($value) {}

    /**
     * Adds a  object to the  object that describes a digest method, digest value, and transform to use for creating an XML digital signature.
     * @param \System\Security\Cryptography\Xml\Reference $reference The   object that describes a digest method, digest value, and transform to use for creating an XML digital signature.
     * @return void
     */
    public function AddReference($reference) {}

    /**
     * Adds a  object to the list of objects to be signed.
     * @param \System\Security\Cryptography\Xml\DataObject $dataObject The  object to add to the list of objects to be signed.
     * @return void
     */
    public function AddObject($dataObject) {}

    /**
     * Determines whether the  property verifies using the public key in the signature.
     * @return bool if the  property verifies; otherwise, .
     */
    public function CheckSignature() {}

    /**
     * Computes an XML digital signature.
     * @return void
     */
    public function ComputeSignature() {}

    /**
     * Returns the  object with the specified ID from the specified  object.
     * @param \System\Xml\XmlDocument $document The  object to retrieve the  object from.
     * @param string $idValue The ID of the  object to retrieve from the  object.
     * @return \System\Xml\XmlElement The  object with the specified ID from the specified  object, or  if it could not be found.
     */
    public function GetIdElement($document, $idValue) {}

}
