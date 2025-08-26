<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ProtectedConfigurationProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The base class to create providers for encrypting and decrypting protected configuration data.
 */
abstract class ProtectedConfigurationProvider extends \System\Configuration\Provider\ProviderBase
{
    /**
     * Encrypts the passed  object from a configuration file.
     * @param \System\Xml\XmlNode $node The  object to encrypt.
     * @return \System\Xml\XmlNode The  object containing encrypted data.
     */
    public function Encrypt($node) {}

    /**
     * Decrypts the passed  object from a configuration file.
     * @param \System\Xml\XmlNode $encryptedNode The  object to decrypt.
     * @return \System\Xml\XmlNode The  object containing decrypted data.
     */
    public function Decrypt($encryptedNode) {}

}
