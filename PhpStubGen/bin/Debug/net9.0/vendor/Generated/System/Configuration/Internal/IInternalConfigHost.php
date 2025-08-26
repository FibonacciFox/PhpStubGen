<?php
declare(strict_types=1);

namespace System\Configuration\Internal;

/**
 * Stub generated from .NET type System.Configuration.Internal.IInternalConfigHost
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines interfaces used by internal .NET structures to initialize application configuration properties.
 */
interface IInternalConfigHost
{
    /**
     * @property bool $SupportsChangeNotifications Returns a value indicating whether the host configuration supports change notification.
     * @property bool $SupportsRefresh Returns a value indicating whether the host configuration supports configuration refresh.
     * @property bool $SupportsPath Returns a value indicating whether the host configuration supports path tags.
     * @property bool $SupportsLocation Returns a value indicating whether the host configuration supports location tags.
     * @property bool $IsRemote Returns a value indicating whether the configuration is remote.
     */
    /**
     * Initializes a configuration host.
     * @param \System\Configuration\Internal\IInternalConfigRoot $configRoot The configuration root object.
     * @param array $hostInitParams The parameter object containing the values used for initializing the configuration host.
     * @return void
     */
    public function Init($configRoot, $hostInitParams);

    /**
     * Returns a value indicating whether a child record is required for a child configuration path.
     * @param string $configPath A string representing the path of the application configuration file.
     * @return bool if child record is required for a child configuration path; otherwise, .
     */
    public function IsConfigRecordRequired($configPath);

    /**
     * Returns a value indicating whether the initialization of a configuration object is considered delayed.
     * @param \System\Configuration\Internal\IInternalConfigRecord $configRecord The  object.
     * @return bool if the initialization of a configuration object is considered delayed; otherwise, .
     */
    public function IsInitDelayed($configRecord);

    /**
     * Indicates a new configuration record requires a complete initialization.
     * @param \System\Configuration\Internal\IInternalConfigRecord $configRecord An  object.
     * @return void
     */
    public function RequireCompleteInit($configRecord);

    /**
     * Returns a value indicating whether a configuration path is to a configuration node whose contents should be treated as a root.
     * @param string $configPath A string representing the path of the application configuration file.
     * @return bool if the configuration path is to a configuration node whose contents should be treated as a root; otherwise, .
     */
    public function IsSecondaryRoot($configPath);

    /**
     * Returns a string representing the configuration file name associated with the  object performing I/O tasks on the configuration file.
     * @param string $configPath A string representing the path of the application configuration file.
     * @return string A string representing the configuration file name associated with the  I/O tasks on the configuration file.
     */
    public function GetStreamName($configPath);

    /**
     * Returns a string representing the configuration file name associated with the  object performing I/O tasks on a remote configuration file.
     * @param string $streamName A string representing the configuration file name associated with the  object performing I/O tasks on the configuration file.
     * @param string $configSource A string representing a path to a remote configuration file.
     * @return string A string representing the configuration file name associated with the  object performing I/O tasks on the configuration file.
     */
    public function GetStreamNameForConfigSource($streamName, $configSource);

    /**
     * Returns the version of the  object associated with configuration file.
     * @param string $streamName A string representing the name of the  object performing I/O tasks on the configuration file.
     * @return \System\Object The version of the  object associated with configuration file.
     */
    public function GetStreamVersion($streamName);

    /**
     * Opens a  to read a configuration file.
     * @param string $streamName A string representing the name of the  object performing I/O tasks on the configuration file.
     * @return \System\IO\Stream A  object.
     */
    public function OpenStreamForRead($streamName);

    /**
     * Indicates that all writing to the configuration file has completed.
     * @param string $streamName A string representing the name of the  object performing I/O tasks on the configuration file.
     * @param bool $success if the write to the configuration file was completed successfully; otherwise, .
     * @param \System\Object $writeContext The write context of the  object performing I/O tasks on the configuration file.
     * @return void
     */
    public function WriteCompleted($streamName, $success, $writeContext);

    /**
     * Deletes the  object performing I/O tasks on the application configuration file.
     * @param string $streamName A string representing the name of the  object performing I/O tasks on the configuration file.
     * @return void
     */
    public function DeleteStream($streamName);

    /**
     * Returns a value indicating whether the file path used by a  object to read a configuration file is a valid path.
     * @param string $streamName A string representing the name of the  object performing I/O tasks on the configuration file.
     * @return bool if the path used by a  object to read a configuration file is a valid path; otherwise, .
     */
    public function IsFile($streamName);

    /**
     * Instructs the  object to monitor an associated  object for changes in a configuration file.
     * @param string $streamName A string representing the name of the  object performing I/O tasks on the configuration file.
     * @param \System\Configuration\Internal\StreamChangeCallback $callback A  object to receive the returned data representing the changes in the configuration file.
     * @return \System\Object An  containing changed configuration settings.
     */
    public function StartMonitoringStreamForChanges($streamName, $callback);

    /**
     * Instructs the   object to stop monitoring an associated  object for changes in a configuration file.
     * @param string $streamName A string representing the name of the  object performing I/O tasks on the configuration file.
     * @param \System\Configuration\Internal\StreamChangeCallback $callback A  object.
     * @return void
     */
    public function StopMonitoringStreamForChanges($streamName, $callback);

    /**
     * Returns a value indicating whether the configuration file is located at a higher level in the configuration hierarchy than the application configuration.
     * @param string $configPath A string representing the path of the application configuration file.
     * @return bool the configuration file is located at a higher level in the configuration hierarchy than the application configuration; otherwise, .
     */
    public function IsAboveApplication($configPath);

    /**
     * Returns the complete path to an application configuration file based on the location subpath.
     * @param string $configPath A string representing the path of the application configuration file.
     * @param string $locationSubPath The subpath location of the configuration file.
     * @return string A string representing the complete path to an application configuration file.
     */
    public function GetConfigPathFromLocationSubPath($configPath, $locationSubPath);

    /**
     * Returns a value indicating whether the configuration object supports a location tag.
     * @param string $configPath A string representing the path of the application configuration file.
     * @return bool if the configuration object supports a location tag; otherwise, .
     */
    public function IsLocationApplicable($configPath);

    /**
     * Determines if a different  definition is allowable for an application configuration object.
     * @param string $configPath A string representing the path of the application configuration file.
     * @param \System\Configuration\ConfigurationAllowDefinition $allowDefinition A  object.
     * @param \System\Configuration\ConfigurationAllowExeDefinition $allowExeDefinition A  object.
     * @return bool if a different  definition is allowable for an application configuration object; otherwise, .
     */
    public function IsDefinitionAllowed($configPath, $allowDefinition, $allowExeDefinition);

    /**
     * Verifies that a configuration definition is allowed for a configuration record.
     * @param string $configPath A string representing the path of the application configuration file.
     * @param \System\Configuration\ConfigurationAllowDefinition $allowDefinition A  object.
     * @param \System\Configuration\ConfigurationAllowExeDefinition $allowExeDefinition A  object.
     * @param \System\Configuration\Internal\IConfigErrorInfo $errorInfo An  object.
     * @return void
     */
    public function VerifyDefinitionAllowed($configPath, $allowDefinition, $allowExeDefinition, $errorInfo);

    /**
     * Returns a value that indicates whether the entire configuration file could be read by a designated  object.
     * @param string $configPath A string representing the path of the application configuration file.
     * @param string $streamName A string representing the name of the  object performing I/O tasks on the configuration file.
     * @return bool if the entire configuration file could be read by the  object designated by ; otherwise, .
     */
    public function PrefetchAll($configPath, $streamName);

    /**
     * Instructs the  object to read a designated section of its associated configuration file.
     * @param string $sectionGroupName A string representing the identifying name of a configuration file section group.
     * @param string $sectionName A string representing the identifying name of a configuration file section.
     * @return bool if a section of the configuration file designated by  and  could be read by a  object; otherwise, .
     */
    public function PrefetchSection($sectionGroupName, $sectionName);

    /**
     * Creates and returns a deprecated context object of the application configuration.
     * @param string $configPath A string representing a path to an application configuration file.
     * @return \System\Object A deprecated context object of the application configuration.
     */
    public function CreateDeprecatedConfigContext($configPath);

    /**
     * Creates and returns a context object for a  of an application configuration.
     * @param string $configPath A string representing the path of the application configuration file.
     * @param string $locationSubPath A string representing a subpath location of the configuration element.
     * @return \System\Object A context object for a  object of an application configuration.
     */
    public function CreateConfigurationContext($configPath, $locationSubPath);

    /**
     * Decrypts an encrypted configuration section and returns it as a string.
     * @param string $encryptedXml An encrypted XML string representing a configuration section.
     * @param \System\Configuration\ProtectedConfigurationProvider $protectionProvider The  object.
     * @param \System\Configuration\ProtectedConfigurationSection $protectedConfigSection The  object.
     * @return string A decrypted configuration section as a string.
     */
    public function DecryptSection($encryptedXml, $protectionProvider, $protectedConfigSection);

    /**
     * Encrypts a configuration section and returns it as a string.
     * @param string $clearTextXml An XML string representing a configuration section to encrypt.
     * @param \System\Configuration\ProtectedConfigurationProvider $protectionProvider The  object.
     * @param \System\Configuration\ProtectedConfigurationSection $protectedConfigSection The  object.
     * @return string An encrypted configuration section represented as a string.
     */
    public function EncryptSection($clearTextXml, $protectionProvider, $protectedConfigSection);

    /**
     * Returns a  object representing the type of the configuration object.
     * @param string $typeName The type name.
     * @param bool $throwOnError to throw an exception if an error occurs; otherwise, .
     * @return \System\Type A  object representing the type of the configuration object.
     */
    public function GetConfigType($typeName, $throwOnError);

    /**
     * Returns a string representing a type name from the  object representing the type of the configuration.
     * @param \System\Type $t A  object.
     * @return string A string representing the type name from a  object representing the type of the configuration.
     */
    public function GetConfigTypeName($t);

    /**
     * Returns a value indicating whether the configuration path is trusted.
     * @param string $configPath A string representing the path of the application configuration file.
     * @return bool if the configuration path is trusted; otherwise, .
     */
    public function IsTrustedConfigPath($configPath);

    /**
     * Returns a value indicating whether a configuration section requires a fully trusted code access security level and does not allow the  attribute to disable implicit link demands.
     * @param \System\Configuration\Internal\IInternalConfigRecord $configRecord The  object.
     * @return bool if the configuration section requires a fully trusted code access security level and does not allow the  attribute to disable implicit link demands; otherwise, .
     */
    public function IsFullTrustSectionWithoutAptcaAllowed($configRecord);

    /**
     * Instructs the host to impersonate and returns an  object required by the internal .NET structure.
     * @return \System\IDisposable An  value.
     */
    public function Impersonate();

    /**
     * @method \System\IO\Stream OpenStreamForRead(string $streamName, bool $assertPermissions)
     * @method void WriteCompleted(string $streamName, bool $success, \System\Object $writeContext, bool $assertPermissions)
     */
}
