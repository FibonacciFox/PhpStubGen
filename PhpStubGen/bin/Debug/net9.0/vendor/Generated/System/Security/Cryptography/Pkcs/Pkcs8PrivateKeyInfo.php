<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.Pkcs8PrivateKeyInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Enables the inspection of and creation of PKCS#8 PrivateKeyInfo and EncryptedPrivateKeyInfo values. This class cannot be inherited.
 */
class Pkcs8PrivateKeyInfo
{
    /**
     * @var \System\Security\Cryptography\Oid
     * Gets the Object Identifier (OID) value identifying the algorithm this key is for.
     */
    public $AlgorithmId;

    /**
     * @var \System\Security\Cryptography\CryptographicAttributeObjectCollection
     * Gets the modifiable collection of attributes for this private key.
     */
    public $Attributes;

    /**
     * Exports a specified key as a PKCS#8 PrivateKeyInfo and returns its decoded interpretation.
     * @param \System\Security\Cryptography\AsymmetricAlgorithm $privateKey The private key to represent in a PKCS#8 PrivateKeyInfo.
     * @return \System\Security\Cryptography\Pkcs\Pkcs8PrivateKeyInfo The decoded interpretation of the exported PKCS#8 PrivateKeyInfo.
     */
    public static function Create($privateKey) {}

    /**
     * Encodes the property data of this instance as a PKCS#8 PrivateKeyInfo and returns the encoding as a byte array.
     * @return array A byte array representing the encoded form of the PKCS#8 PrivateKeyInfo.
     */
    public function Encode() {}

}
