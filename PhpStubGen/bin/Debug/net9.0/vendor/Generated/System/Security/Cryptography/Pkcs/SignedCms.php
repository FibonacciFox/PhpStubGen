<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.SignedCms
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  class enables signing and verifying of CMS/PKCS #7 messages.
 */
class SignedCms
{
    /**
     * @var int
     * The  property retrieves the version of the CMS/PKCS #7 message.
     */
    public $Version;

    /**
     * @var \System\Security\Cryptography\Pkcs\ContentInfo
     * The  property retrieves the inner contents of the encoded CMS/PKCS #7 message.
     */
    public $ContentInfo;

    /**
     * @var bool
     * The  property retrieves whether the  object is for a detached signature.
     */
    public $Detached;

    /**
     * @var \System\Security\Cryptography\X509Certificates\X509Certificate2Collection
     * The  property retrieves the certificates associated with the encoded CMS/PKCS #7 message.
     */
    public $Certificates;

    /**
     * @var \System\Security\Cryptography\Pkcs\SignerInfoCollection
     * The  property retrieves the  collection associated with the CMS/PKCS #7 message.
     */
    public $SignerInfos;

    /**
     * @method void ComputeSignature(\System\Security\Cryptography\Pkcs\CmsSigner $signer)
     * @method void ComputeSignature(\System\Security\Cryptography\Pkcs\CmsSigner $signer, bool $silent)
     * @method void RemoveSignature(\System\Security\Cryptography\Pkcs\SignerInfo $signerInfo)
     * @method void CheckSignature(\System\Security\Cryptography\X509Certificates\X509Certificate2Collection $extraStore, bool $verifySignatureOnly)
     */
    /**
     * The  method encodes the information in the object into a CMS/PKCS #7 message.
     * @return array An array of byte values that represents the encoded message. The encoded message can be decoded by the  method.
     */
    public function Encode() {}

    /**
     * The  method decodes an encoded  message. Upon successful decoding, the decoded information can be retrieved from the properties of the  object.
     * @param array $encodedMessage Array of byte values that represents the encoded CMS/PKCS #7 message to be decoded.
     * @return void
     */
    public function Decode($encodedMessage) {}

    /**
     * Creates a signature and adds the signature to the CMS/PKCS #7 message.
     * @return void
     */
    public function ComputeSignature() {}

    /**
     * Removes the signature at the specified index of the  collection.
     * @param int $index The zero-based index of the signature to remove.
     * @return void
     */
    public function RemoveSignature($index) {}

    /**
     * The  method verifies the digital signatures on the signed CMS/PKCS #7 message and, optionally, validates the signers' certificates.
     * @param bool $verifySignatureOnly A  value that specifies whether only the digital signatures are verified without the signers' certificates being validated. If  is , only the digital signatures are verified. If it is , the digital signatures are verified, the signers' certificates are validated, and the purposes of the certificates are validated. The purposes of a certificate are considered valid if the certificate has no key usage or if the key usage supports digital signatures or nonrepudiation.
     * @return void
     */
    public function CheckSignature($verifySignatureOnly) {}

    /**
     * The  method verifies the data integrity of the CMS/PKCS #7 message.  is a specialized method used in specific security infrastructure applications that only wish to check the hash of the CMS message, rather than perform a full digital signature verification.  does not authenticate the author nor sender of the message because this method does not involve verifying a digital signature. For general-purpose checking of the integrity and authenticity of a CMS/PKCS #7 message, use the  or  methods.
     * @return void
     */
    public function CheckHash() {}

    /**
     * Adds a certificate to the collection of certificates for the encoded CMS/PKCS #7 message.
     * @param \System\Security\Cryptography\X509Certificates\X509Certificate2 $certificate The certificate to add to the collection.
     * @return void
     */
    public function AddCertificate($certificate) {}

    /**
     * Removes the specified certificate from the collection of certificates for the encoded CMS/PKCS #7 message.
     * @param \System\Security\Cryptography\X509Certificates\X509Certificate2 $certificate The certificate to remove from the collection.
     * @return void
     */
    public function RemoveCertificate($certificate) {}

}
