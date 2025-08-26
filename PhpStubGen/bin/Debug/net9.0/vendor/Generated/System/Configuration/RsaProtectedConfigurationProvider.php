<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.RsaProtectedConfigurationProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a  instance that uses RSA encryption to encrypt and decrypt configuration data.
 */
class RsaProtectedConfigurationProvider extends \System\Configuration\ProtectedConfigurationProvider
{
    /**
     * @var string
     * Gets the name of the key container.
     */
    public $KeyContainerName;

    /**
     * @var string
     * Gets the name of the Windows cryptography API (crypto API) cryptographic service provider (CSP).
     */
    public $CspProviderName;

    /**
     * @var bool
     * Gets a value that indicates whether the  object is using the machine key container.
     */
    public $UseMachineContainer;

    /**
     * @var bool
     * Gets a value that indicates whether the provider is using Optimal Asymmetric Encryption Padding (OAEP) key exchange data.
     */
    public $UseOAEP;

    /**
     * @var bool
     * Gets a value indicating whether the provider uses FIPS.
     */
    public $UseFIPS;

    /**
     * @var \System\Security\Cryptography\RSAParameters
     * Gets the public key used by the provider.
     */
    public $RsaPublicKey;

    /**
     * Decrypts the XML node passed to it.
     * @param \System\Xml\XmlNode $encryptedNode The  to decrypt.
     * @return \System\Xml\XmlNode The decrypted XML node.
     */
    public function Decrypt($encryptedNode) {}

    /**
     * Encrypts the XML node passed to it.
     * @param \System\Xml\XmlNode $node The  to encrypt.
     * @return \System\Xml\XmlNode An encrypted  object.
     */
    public function Encrypt($node) {}

    /**
     * Adds a key to the RSA key container.
     * @param int $keySize The size of the key to add.
     * @param bool $exportable to indicate that the key is exportable; otherwise, .
     * @return void
     */
    public function AddKey($keySize, $exportable) {}

    /**
     * Removes a key from the RSA key container.
     * @return void
     */
    public function DeleteKey() {}

    /**
     * Imports an RSA key into the key container.
     * @param string $xmlFileName The file name and path to import the key from.
     * @param bool $exportable to indicate that the key is exportable; otherwise, .
     * @return void
     */
    public function ImportKey($xmlFileName, $exportable) {}

    /**
     * Exports an RSA key from the key container.
     * @param string $xmlFileName The file name and path to export the key to.
     * @param bool $includePrivateParameters to indicate that private parameters are exported; otherwise, .
     * @return void
     */
    public function ExportKey($xmlFileName, $includePrivateParameters) {}

}
