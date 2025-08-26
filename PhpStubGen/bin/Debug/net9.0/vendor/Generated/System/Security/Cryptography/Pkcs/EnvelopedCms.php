<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.EnvelopedCms
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a CMS/PKCS#7 structure for enveloped data.
 */
class EnvelopedCms
{
    /**
     * @var int
     * Gets the version of the decoded enveloped CMS/PKCS#7 message.
     */
    public $Version;

    /**
     * @var \System\Security\Cryptography\Pkcs\ContentInfo
     * Gets the content information for the enveloped CMS/PKCS#7 message.
     */
    public $ContentInfo;

    /**
     * @var \System\Security\Cryptography\Pkcs\AlgorithmIdentifier
     * Gets the identifier of the symmetric encryption algorithm associated with this message.
     */
    public $ContentEncryptionAlgorithm;

    /**
     * @var \System\Security\Cryptography\X509Certificates\X509Certificate2Collection
     * Gets the collection of certificates associated with the enveloped CMS/PKCS#7 message.
     */
    public $Certificates;

    /**
     * @var \System\Security\Cryptography\CryptographicAttributeObjectCollection
     * Gets the collection of unprotected (unencrypted) attributes associated with the enveloped CMS/PKCS#7 message.
     */
    public $UnprotectedAttributes;

    /**
     * @var \System\Security\Cryptography\Pkcs\RecipientInfoCollection
     * Gets a collection that represents the recipients list for a decoded message. The default value is an empty collection.
     */
    public $RecipientInfos;

    /**
     * @method void Encrypt(\System\Security\Cryptography\Pkcs\CmsRecipientCollection $recipients)
     * @method void Decrypt(\System\Security\Cryptography\Pkcs\RecipientInfo $recipientInfo)
     * @method void Decrypt(\System\Security\Cryptography\Pkcs\RecipientInfo $recipientInfo, \System\Security\Cryptography\X509Certificates\X509Certificate2Collection $extraStore)
     * @method void Decrypt(\System\Security\Cryptography\X509Certificates\X509Certificate2Collection $extraStore)
     * @method void Decrypt(\System\Security\Cryptography\Pkcs\RecipientInfo $recipientInfo, \System\Security\Cryptography\AsymmetricAlgorithm $privateKey)
     */
    /**
     * Encrypts the contents of the CMS/PKCS#7 message for a single specified recipient.
     * @param \System\Security\Cryptography\Pkcs\CmsRecipient $recipient The recipient information describing the single recipient of this message.
     * @return void
     */
    public function Encrypt($recipient) {}

    /**
     * Encodes the contents of the enveloped CMS/PKCS#7 message and returns it as a byte array.
     * @return array A byte array representing the encoded form of the CMS/PKCS#7 message.
     */
    public function Encode() {}

    /**
     * Decodes an array of bytes as a CMS/PKCS#7 EnvelopedData message.
     * @param array $encodedMessage The byte array containing the sequence of bytes to decode.
     * @return void
     */
    public function Decode($encodedMessage) {}

    /**
     * Decrypts the contents of the decoded enveloped CMS/PKCS#7 message via any available recipient by searching certificate stores for a matching certificate and key.
     * @return void
     */
    public function Decrypt() {}

}
