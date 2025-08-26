<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.DpapiProtectedConfigurationProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a  object that uses the Windows data protection API (DPAPI) to encrypt and decrypt configuration data.
 */
class DpapiProtectedConfigurationProvider extends \System\Configuration\ProtectedConfigurationProvider
{
    /**
     * @var bool
     * Gets a value that indicates whether the  object is using machine-specific or user-account-specific protection.
     */
    public $UseMachineProtection;

    /**
     * Decrypts the passed  object.
     * @param \System\Xml\XmlNode $encryptedNode The  object to decrypt.
     * @return \System\Xml\XmlNode A decrypted  object.
     */
    public function Decrypt($encryptedNode) {}

    /**
     * Encrypts the passed  object.
     * @param \System\Xml\XmlNode $node The  object to encrypt.
     * @return \System\Xml\XmlNode An encrypted  object.
     */
    public function Encrypt($node) {}

    /**
     * Initializes the provider with default settings.
     * @param string $name The provider name to use for the object.
     * @param \System\Collections\Specialized\NameValueCollection $configurationValues A  collection of values to use when initializing the object.
     * @return void
     */
    public function Initialize($name, $configurationValues) {}

}
