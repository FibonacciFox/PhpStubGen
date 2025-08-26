<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.Pkcs12Builder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Enables the creation of PKCS#12 PFX data values. This class cannot be inherited.
 */
class Pkcs12Builder
{
    /**
     * @var bool
     * Gets a value that indicates whether the PFX data has been sealed.
     */
    public $IsSealed;

    /**
     * @method void AddSafeContentsEncrypted(\System\Security\Cryptography\Pkcs\Pkcs12SafeContents $safeContents, string $password, \System\Security\Cryptography\PbeParameters $pbeParameters)
     */
    /**
     * Add contents to the PFX in an bundle encrypted with a byte-based password from a byte array.
     * @param \System\Security\Cryptography\Pkcs\Pkcs12SafeContents $safeContents The contents to add to the PFX.
     * @param array $passwordBytes The byte array to use as a password when encrypting the contents.
     * @param \System\Security\Cryptography\PbeParameters $pbeParameters The password-based encryption (PBE) parameters to use when encrypting the contents.
     * @return void
     */
    public function AddSafeContentsEncrypted($safeContents, $passwordBytes, $pbeParameters) {}

    /**
     * Add contents to the PFX without encrypting them.
     * @param \System\Security\Cryptography\Pkcs\Pkcs12SafeContents $safeContents The contents to add to the PFX.
     * @return void
     */
    public function AddSafeContentsUnencrypted($safeContents) {}

    /**
     * Encodes the contents of a sealed PFX and returns it as a byte array.
     * @return array A byte array representing the encoded form of the PFX.
     */
    public function Encode() {}

    /**
     * Seals the PFX against further changes by applying a password-based Message Authentication Code (MAC) over the contents with a password from a string.
     * @param string $password The password to use as a key for computing the MAC.
     * @param \System\Security\Cryptography\HashAlgorithmName $hashAlgorithm The hash algorithm to use when computing the MAC.
     * @param int $iterationCount The iteration count for the Key Derivation Function (KDF) used in computing the MAC.
     * @return void
     */
    public function SealWithMac($password, $hashAlgorithm, $iterationCount) {}

    /**
     * Seals the PFX from further changes without applying tamper-protection.
     * @return void
     */
    public function SealWithoutIntegrity() {}

}
