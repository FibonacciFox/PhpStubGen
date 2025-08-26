<?php
declare(strict_types=1);

namespace System\Security\Cryptography;

/**
 * Stub generated from .NET type System.Security.Cryptography.ProtectedData
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides methods for encrypting and decrypting data. This class cannot be inherited.
 */
abstract class ProtectedData
{
    /**
     * Encrypts the data in a specified byte array and returns a byte array that contains the encrypted data.
     * @param array $userData A byte array that contains data to encrypt.
     * @param array $optionalEntropy An optional additional byte array used to increase the complexity of the encryption, or  for no additional complexity.
     * @param \System\Security\Cryptography\DataProtectionScope $scope One of the enumeration values that specifies the scope of encryption.
     * @return array A byte array representing the encrypted data.
     */
    public static function Protect($userData, $optionalEntropy, $scope) {}

    /**
     * Decrypts the data in a specified byte array and returns a byte array that contains the decrypted data.
     * @param array $encryptedData A byte array containing data encrypted using the  method.
     * @param array $optionalEntropy An optional additional byte array that was used to encrypt the data, or  if the additional byte array was not used.
     * @param \System\Security\Cryptography\DataProtectionScope $scope One of the enumeration values that specifies the scope of data protection that was used to encrypt the data.
     * @return array A byte array representing the decrypted data.
     */
    public static function Unprotect($encryptedData, $optionalEntropy, $scope) {}

}
