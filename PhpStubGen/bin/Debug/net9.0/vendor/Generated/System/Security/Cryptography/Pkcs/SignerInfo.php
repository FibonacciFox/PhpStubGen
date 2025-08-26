<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.SignerInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  class represents a signer associated with a  object that represents a CMS/PKCS #7 message.
 */
class SignerInfo
{
    /**
     * @var int
     * The  property retrieves the signer information version.
     */
    public $Version;

    /**
     * @var \System\Security\Cryptography\Pkcs\SubjectIdentifier
     * The  property retrieves the certificate identifier of the signer associated with the signer information.
     */
    public $SignerIdentifier;

    /**
     * @var \System\Security\Cryptography\CryptographicAttributeObjectCollection
     * The  property retrieves the  collection of signed attributes that is associated with the signer information. Signed attributes are signed along with the rest of the message content.
     */
    public $SignedAttributes;

    /**
     * @var \System\Security\Cryptography\CryptographicAttributeObjectCollection
     * The  property retrieves the  collection of unsigned attributes that is associated with the  content. Unsigned attributes can be modified without invalidating the signature.
     */
    public $UnsignedAttributes;

    /**
     * @var \System\Security\Cryptography\X509Certificates\X509Certificate2
     * The  property retrieves the signing certificate associated with the signer information.
     */
    public $Certificate;

    /**
     * @var \System\Security\Cryptography\Pkcs\SignerInfoCollection
     * The  property retrieves the set of counter signers associated with the signer information.
     */
    public $CounterSignerInfos;

    /**
     * @var \System\Security\Cryptography\Oid
     * The  property retrieves the  object that represents the hash algorithm used in the computation of the signatures.
     */
    public $DigestAlgorithm;

    /**
     * @var \System\Security\Cryptography\Oid
     * Gets the identifier for the signature algorithm used by the current  object.
     */
    public $SignatureAlgorithm;

    /**
     * @method void ComputeCounterSignature(\System\Security\Cryptography\Pkcs\CmsSigner $signer)
     * @method void RemoveCounterSignature(\System\Security\Cryptography\Pkcs\SignerInfo $counterSignerInfo)
     * @method void CheckSignature(\System\Security\Cryptography\X509Certificates\X509Certificate2Collection $extraStore, bool $verifySignatureOnly)
     */
    /**
     * Retrieves the signature for the current  object.
     * @return array The signature for the current  object.
     */
    public function GetSignature() {}

    /**
     * Adds the specified attribute to the current document.
     * @param \System\Security\Cryptography\AsnEncodedData $unsignedAttribute
     * @return void
     */
    public function AddUnsignedAttribute($unsignedAttribute) {}

    /**
     * Removes the specified attribute from the current document.
     * @param \System\Security\Cryptography\AsnEncodedData $unsignedAttribute
     * @return void
     */
    public function RemoveUnsignedAttribute($unsignedAttribute) {}

    /**
     * The  method prompts the user to select a signing certificate, creates a countersignature, and adds the signature to the CMS/PKCS #7 message. Countersignatures are restricted to one level.
     * @return void
     */
    public function ComputeCounterSignature() {}

    /**
     * The  method removes the countersignature at the specified index of the  collection.
     * @param int $index The zero-based index of the countersignature to remove.
     * @return void
     */
    public function RemoveCounterSignature($index) {}

    /**
     * The  method verifies the digital signature of the message and, optionally, validates the certificate.
     * @param bool $verifySignatureOnly A bool value that specifies whether only the digital signature is verified. If  is , only the signature is verified. If  is , the digital signature is verified, the certificate chain is validated, and the purposes of the certificates are validated. The purposes of the certificate are considered valid if the certificate has no key usage or if the key usage supports digital signature or nonrepudiation.
     * @return void
     */
    public function CheckSignature($verifySignatureOnly) {}

    /**
     * The  method verifies the data integrity of the CMS/PKCS #7 message signer information.  is a specialized method used in specific security infrastructure applications in which the subject uses the HashOnly member of the  enumeration when setting up a  object.  does not authenticate the signer information because this method does not involve verifying a digital signature. For general-purpose checking of the integrity and authenticity of CMS/PKCS #7 message signer information and countersignatures, use the  or  methods.
     * @return void
     */
    public function CheckHash() {}

}
