<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.Pkcs12SafeContents
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a PKCS#12 SafeContents value. This class cannot be inherited.
 */
class Pkcs12SafeContents
{
    /**
     * @var \System\Security\Cryptography\Pkcs\Pkcs12ConfidentialityMode
     * Gets a value that indicates the type of encryption applied to the contents.
     */
    public $ConfidentialityMode;

    /**
     * @var bool
     * Gets a value that indicates whether this instance in a read-only state.
     */
    public $IsReadOnly;

    /**
     * @method \System\Security\Cryptography\Pkcs\Pkcs12ShroudedKeyBag AddShroudedKey(\System\Security\Cryptography\AsymmetricAlgorithm $key, string $password, \System\Security\Cryptography\PbeParameters $pbeParameters)
     * @method void Decrypt(string $password)
     */
    /**
     * Adds a SafeBag to the SafeContents.
     * @param \System\Security\Cryptography\Pkcs\Pkcs12SafeBag $safeBag The SafeBag value to add.
     * @return void
     */
    public function AddSafeBag($safeBag) {}

    /**
     * Adds a certificate to the SafeContents via a new  and returns the newly created bag instance.
     * @param \System\Security\Cryptography\X509Certificates\X509Certificate2 $certificate The certificate to add.
     * @return \System\Security\Cryptography\Pkcs\Pkcs12CertBag The bag instance which was added to the SafeContents.
     */
    public function AddCertificate($certificate) {}

    /**
     * Adds an asymmetric private key to the SafeContents via a new  and returns the newly created bag instance.
     * @param \System\Security\Cryptography\AsymmetricAlgorithm $key The asymmetric private key to add.
     * @return \System\Security\Cryptography\Pkcs\Pkcs12KeyBag The bag instance which was added to the SafeContents.
     */
    public function AddKeyUnencrypted($key) {}

    /**
     * Adds a nested SafeContents to the SafeContents via a new  and returns the newly created bag instance.
     * @param \System\Security\Cryptography\Pkcs\Pkcs12SafeContents $safeContents The nested contents to add to the SafeContents.
     * @return \System\Security\Cryptography\Pkcs\Pkcs12SafeContentsBag The bag instance which was added to the SafeContents.
     */
    public function AddNestedContents($safeContents) {}

    /**
     * Adds an encrypted asymmetric private key to the SafeContents via a new  from a byte-based password in an array and returns the newly created bag instance.
     * @param \System\Security\Cryptography\AsymmetricAlgorithm $key The asymmetric private key to add.
     * @param array $passwordBytes The bytes to use as a password when encrypting the key material.
     * @param \System\Security\Cryptography\PbeParameters $pbeParameters The password-based encryption (PBE) parameters to use when encrypting the key material.
     * @return \System\Security\Cryptography\Pkcs\Pkcs12ShroudedKeyBag The bag instance which was added to the SafeContents.
     */
    public function AddShroudedKey($key, $passwordBytes, $pbeParameters) {}

    /**
     * Decrypts the contents of this SafeContents value using a byte-based password from an array.
     * @param array $passwordBytes The bytes to use as a password for decrypting the encrypted contents.
     * @return void
     */
    public function Decrypt($passwordBytes) {}

}
