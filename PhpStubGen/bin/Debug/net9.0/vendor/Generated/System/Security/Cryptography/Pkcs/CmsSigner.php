<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.CmsSigner
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a potential signer for a CMS/PKCS#7 signed message.
 */
class CmsSigner
{
    /**
     * @var \System\Security\Cryptography\X509Certificates\X509Certificate2
     * The  property sets or retrieves the  object that represents the signing certificate.
     */
    public $Certificate;

    /**
     * @var \System\Security\Cryptography\AsymmetricAlgorithm
     * Gets or sets the private key object to use during signing.
     */
    public $PrivateKey;

    /**
     * @var \System\Security\Cryptography\X509Certificates\X509Certificate2Collection
     * Gets a collection of certificates which are considered with  and .
     */
    public $Certificates;

    /**
     * @var \System\Security\Cryptography\Oid
     * Gets or sets the algorithm identifier for the hash algorithm to use with the signature.
     */
    public $DigestAlgorithm;

    /**
     * @var \System\Security\Cryptography\X509Certificates\X509IncludeOption
     * Gets or sets the option indicating how much of a the signer certificate's certificate chain should be embedded in the signed message.
     */
    public $IncludeOption;

    /**
     * @var \System\Security\Cryptography\CryptographicAttributeObjectCollection
     * Gets a collections of attributes to associate with this signature that are also protected by the signature.
     */
    public $SignedAttributes;

    /**
     * @var \System\Security\Cryptography\CryptographicAttributeObjectCollection
     * Gets a collections of attributes to associate with this signature that are not protected by the signature.
     */
    public $UnsignedAttributes;

    /**
     * @var \System\Security\Cryptography\Pkcs\SubjectIdentifierType
     * Gets the scheme to use for identifying which signing certificate was used.
     */
    public $SignerIdentifierType;

}
