<?php
declare(strict_types=1);

namespace System\Configuration\Internal;

/**
 * Stub generated from .NET type System.Configuration.Internal.DelegatingConfigHost
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Delegates all members of the  interface to another instance of a host.
 */
class DelegatingConfigHost implements \System\Configuration\Internal\IInternalConfigHost, \System\Configuration\Internal\IInternalConfigHostPaths
{
    /**
     * @var bool
     * Gets a value indicating whether the host configuration supports change notifications.
     */
    public $SupportsChangeNotifications;

    /**
     * @var bool
     * Gets a value indicating whether the host configuration supports refresh.
     */
    public $SupportsRefresh;

    /**
     * @var bool
     * Gets a value indicating whether the host configuration has path support.
     */
    public $SupportsPath;

    /**
     * @var bool
     * Gets a value indicating whether the host configuration supports location tags.
     */
    public $SupportsLocation;

    /**
     * @var bool
     * Gets a value indicating whether the configuration is remote.
     */
    public $IsRemote;

    /**
     * @var bool
     * Determines if the delegated host has a local configuration.
     */
    public $HasLocalConfig;

    /**
     * @var bool
     * Determines if the delegated host has a roaming configuration.
     */
    public $HasRoamingConfig;

    /**
     * @var bool
     * Determines if the application configuration file comes from a non-local URI (that is, http://) or is a local file.
     */
    public $IsAppConfigHttp;

    /**
     * @method \System\IO\Stream OpenStreamForRead(string $streamName, bool $assertPermissions)
     * @method void WriteCompleted(string $streamName, bool $success, \System\Object $writeContext, bool $assertPermissions)
     */
    /**
     * Initializes the configuration host.
     * @param \System\Configuration\Internal\IInternalConfigRoot $configRoot An  object.
     * @param array $hostInitParams A parameter object containing the values used for initializing the configuration host.
     * @return void
     */
    public function Init($configRoot, $hostInitParams) {}

    /**
     * Returns a value indicating whether a configuration record is required for the host configuration initialization.
     * @param string $configPath A string representing the path to a configuration file.
     * @return bool if a configuration record is required for the host configuration initialization; otherwise, .
     */
    public function IsConfigRecordRequired($configPath) {}

    /**
     * Returns a value indicating whether the initialization of a configuration object is considered delayed.
     * @param \System\Configuration\Internal\IInternalConfigRecord $configRecord The  object.
     * @return bool if the initialization of a configuration object is considered delayed; otherwise, .
     */
    public function IsInitDelayed($configRecord) {}

    /**
     * Indicates that a new configuration record requires a complete initialization.
     * @param \System\Configuration\Internal\IInternalConfigRecord $configRecord An  object.
     * @return void
     */
    public function RequireCompleteInit($configRecord) {}

    /**
     * Returns a value indicating whether a configuration path is to a configuration node whose contents should be treated as a root.
     * @param string $configPath A string representing the path to a configuration file.
     * @return bool if the configuration path is to a configuration node whose contents should be treated as a root; otherwise, .
     */
    public function IsSecondaryRoot($configPath) {}

    /**
     * Returns the name of a  object performing I/O tasks on a configuration file.
     * @param string $configPath A string representing the path to a configuration file.
     * @return string A string representing the name of a  object performing I/O tasks on a configuration file.
     */
    public function GetStreamName($configPath) {}

    /**
     * Returns the name of a  object performing I/O tasks on a configuration source.
     * @param string $streamName The name of a  object performing I/O tasks on a configuration file.
     * @param string $configSource A string representing the configuration source.
     * @return string A string representing the name of a  object performing I/O tasks on a configuration source.
     */
    public function GetStreamNameForConfigSource($streamName, $configSource) {}

    /**
     * Returns a  object representing the version of a  object performing I/O tasks on a configuration file.
     * @param string $streamName The name of a  object performing I/O tasks on a configuration file.
     * @return \System\Object A  object representing the version of a  object performing I/O tasks on a configuration file.
     */
    public function GetStreamVersion($streamName) {}

    /**
     * Opens a  object to read a configuration file.
     * @param string $streamName The name of a  object performing I/O tasks on a configuration file.
     * @return \System\IO\Stream The object specified by .
     */
    public function OpenStreamForRead($streamName) {}

    /**
     * Indicates that all writing to the configuration file has completed.
     * @param string $streamName The name of a  object performing I/O tasks on a configuration file.
     * @param bool $success if writing to the configuration file completed successfully; otherwise, .
     * @param \System\Object $writeContext The write context of the  object performing I/O tasks on the configuration file.
     * @return void
     */
    public function WriteCompleted($streamName, $success, $writeContext) {}

    /**
     * Deletes the  object performing I/O tasks on a configuration file.
     * @param string $streamName The name of a  object performing I/O tasks on a configuration file.
     * @return void
     */
    public function DeleteStream($streamName) {}

    /**
     * Returns a value indicating whether the file path used by a  object to read a configuration file is a valid path.
     * @param string $streamName The name of a  object performing I/O tasks on a configuration file.
     * @return bool if the path used by a  object to read a configuration file is a valid path; otherwise, .
     */
    public function IsFile($streamName) {}

    /**
     * Instructs the host to monitor an associated  object for changes in a configuration file.
     * @param string $streamName The name of a  object performing I/O tasks on a configuration file.
     * @param \System\Configuration\Internal\StreamChangeCallback $callback A  object to receive the returned data representing the changes in the configuration file.
     * @return \System\Object An  instance containing changed configuration settings.
     */
    public function StartMonitoringStreamForChanges($streamName, $callback) {}

    /**
     * Instructs the host object to stop monitoring an associated  object for changes in a configuration file.
     * @param string $streamName The name of a  object performing I/O tasks on a configuration file.
     * @param \System\Configuration\Internal\StreamChangeCallback $callback A  object.
     * @return void
     */
    public function StopMonitoringStreamForChanges($streamName, $callback) {}

    /**
     * Returns a value indicating whether the configuration is above the application configuration in the configuration hierarchy.
     * @param string $configPath A string representing the path to a configuration file.
     * @return bool if the configuration is above the application configuration in the configuration hierarchy; otherwise, .
     */
    public function IsAboveApplication($configPath) {}

    /**
     * Restricts or allows definitions in the host configuration.
     * @param string $configPath A string representing the path to a configuration file.
     * @param \System\Configuration\ConfigurationAllowDefinition $allowDefinition The  object.
     * @param \System\Configuration\ConfigurationAllowExeDefinition $allowExeDefinition The  object.
     * @return bool if the grant or restriction of definitions in the host configuration was successful; otherwise, .
     */
    public function IsDefinitionAllowed($configPath, $allowDefinition, $allowExeDefinition) {}

    /**
     * Verifies that a configuration definition is allowed for a configuration record.
     * @param string $configPath A string representing the path to a configuration file.
     * @param \System\Configuration\ConfigurationAllowDefinition $allowDefinition An  object.
     * @param \System\Configuration\ConfigurationAllowExeDefinition $allowExeDefinition A  object.
     * @param \System\Configuration\Internal\IConfigErrorInfo $errorInfo An  object.
     * @return void
     */
    public function VerifyDefinitionAllowed($configPath, $allowDefinition, $allowExeDefinition, $errorInfo) {}

    /**
     * Returns a configuration path based on a location subpath.
     * @param string $configPath A string representing the path to a configuration file.
     * @param string $locationSubPath A string representing a location subpath.
     * @return string A string representing a configuration path.
     */
    public function GetConfigPathFromLocationSubPath($configPath, $locationSubPath) {}

    /**
     * Returns a value indicating whether the configuration object supports a location tag.
     * @param string $configPath A string representing the path to a configuration file.
     * @return bool if the configuration object supports a location tag; otherwise, .
     */
    public function IsLocationApplicable($configPath) {}

    /**
     * Returns a value indicating whether the entire configuration file could be read by a designated  object.
     * @param string $configPath A string representing the path to a configuration file.
     * @param string $streamName The name of a  object performing I/O tasks on a configuration file.
     * @return bool if the entire configuration file could be read by the  object designated by ; otherwise, .
     */
    public function PrefetchAll($configPath, $streamName) {}

    /**
     * Instructs the  object to read a designated section of its associated configuration file.
     * @param string $sectionGroupName A string representing the name of a section group in the configuration file.
     * @param string $sectionName A string representing the name of a section in the configuration file.
     * @return bool if a section of the configuration file designated by the  and  parameters can be read by a  object; otherwise, .
     */
    public function PrefetchSection($sectionGroupName, $sectionName) {}

    /**
     * Creates a deprecated configuration context.
     * @param string $configPath A string representing the path to a configuration file.
     * @return \System\Object A  representing a deprecated configuration context.
     */
    public function CreateDeprecatedConfigContext($configPath) {}

    /**
     * Creates a new configuration context.
     * @param string $configPath A string representing the path to a configuration file.
     * @param string $locationSubPath A string representing a location subpath.
     * @return \System\Object A  representing a new configuration context.
     */
    public function CreateConfigurationContext($configPath, $locationSubPath) {}

    /**
     * Decrypts an encrypted configuration section.
     * @param string $encryptedXml An encrypted section of a configuration file.
     * @param \System\Configuration\ProtectedConfigurationProvider $protectionProvider An object containing the providers that encrypt and decrypt protected configuration data.
     * @param \System\Configuration\ProtectedConfigurationSection $protectedConfigSection An object that provides programatic access to the configProtectedData configuration section.
     * @return string A string representing a decrypted configuration section.
     */
    public function DecryptSection($encryptedXml, $protectionProvider, $protectedConfigSection) {}

    /**
     * Encrypts a section of a configuration object.
     * @param string $clearTextXml A section of the configuration that is not encrypted.
     * @param \System\Configuration\ProtectedConfigurationProvider $protectionProvider An object containing the providers that encrypt and decrypt protected configuration data.
     * @param \System\Configuration\ProtectedConfigurationSection $protectedConfigSection An object that provides programatic access to the configProtectedData configuration section.
     * @return string A string representing an encrypted section of the configuration object.
     */
    public function EncryptSection($clearTextXml, $protectionProvider, $protectedConfigSection) {}

    /**
     * Returns a  representing the type of the configuration.
     * @param string $typeName A string representing the configuration type.
     * @param bool $throwOnError if an exception should be thrown if an error is encountered;  if an exception should not be thrown if an error is encountered.
     * @return \System\Type A  representing the type of the configuration.
     */
    public function GetConfigType($typeName, $throwOnError) {}

    /**
     * Returns a string representing the type name of the configuration object.
     * @param \System\Type $t A  object.
     * @return string A string representing the type name of the configuration object.
     */
    public function GetConfigTypeName($t) {}

    /**
     * Invokes the delegated host's method that refreshes configuration paths.
     * @return void
     */
    public function RefreshConfigPaths() {}

    /**
     * Returns a value indicating whether the configuration path is trusted.
     * @param string $configPath A string representing the path to a configuration file.
     * @return bool if the configuration path is trusted; otherwise, .
     */
    public function IsTrustedConfigPath($configPath) {}

    /**
     * Returns a value indicating whether a configuration section requires a fully trusted code access security level and does not allow the  attribute to disable implicit link demands.
     * @param \System\Configuration\Internal\IInternalConfigRecord $configRecord The  object.
     * @return bool if the configuration section requires a fully trusted code access security level and does not allow the  attribute to disable implicit link demands; otherwise, .
     */
    public function IsFullTrustSectionWithoutAptcaAllowed($configRecord) {}

    /**
     * Instructs the host to impersonate and returns an  object required internally by .NET.
     * @return \System\IDisposable An  value.
     */
    public function Impersonate() {}

    /**
     * @return bool
     */
    public function get_SupportsChangeNotifications() {}

    /**
     * @return bool
     */
    public function get_SupportsRefresh() {}

    /**
     * @return bool
     */
    public function get_SupportsPath() {}

    /**
     * @return bool
     */
    public function get_SupportsLocation() {}

    /**
     * @return bool
     */
    public function get_IsRemote() {}

    /**
     * @return bool
     */
    public function get_HasLocalConfig() {}

    /**
     * @return bool
     */
    public function get_HasRoamingConfig() {}

    /**
     * @return bool
     */
    public function get_IsAppConfigHttp() {}

}
