<?php
declare(strict_types=1);

namespace Microsoft\Win32;

/**
 * Stub generated from .NET type Microsoft.Win32.RegistryKey
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a key-level node in the Windows registry. This class is a registry encapsulation.
 */
class RegistryKey extends \System\MarshalByRefObject implements \System\IDisposable
{
    /**
     * @var int
     * Retrieves the count of subkeys of the current key.
     */
    public $SubKeyCount;

    /**
     * @var \Microsoft\Win32\RegistryView
     * Gets the view that was used to create the registry key.
     */
    public $View;

    /**
     * @var \Microsoft\Win32\SafeHandles\SafeRegistryHandle
     * Gets a  object that represents the registry key that the current  object encapsulates.
     */
    public $Handle;

    /**
     * @var int
     * Retrieves the count of values in the key.
     */
    public $ValueCount;

    /**
     * @var string
     * Retrieves the name of the key.
     */
    public $Name;

    /**
     * @method \Microsoft\Win32\RegistryKey CreateSubKey(string $subkey, bool $writable)
     * @method \Microsoft\Win32\RegistryKey CreateSubKey(string $subkey, bool $writable, \Microsoft\Win32\RegistryOptions $options)
     * @method \Microsoft\Win32\RegistryKey CreateSubKey(string $subkey, \Microsoft\Win32\RegistryKeyPermissionCheck $permissionCheck)
     * @method \Microsoft\Win32\RegistryKey CreateSubKey(string $subkey, \Microsoft\Win32\RegistryKeyPermissionCheck $permissionCheck, \Microsoft\Win32\RegistryOptions $registryOptions, \System\Security\AccessControl\RegistrySecurity $registrySecurity)
     * @method \Microsoft\Win32\RegistryKey CreateSubKey(string $subkey, \Microsoft\Win32\RegistryKeyPermissionCheck $permissionCheck, \System\Security\AccessControl\RegistrySecurity $registrySecurity)
     * @method \Microsoft\Win32\RegistryKey CreateSubKey(string $subkey, \Microsoft\Win32\RegistryKeyPermissionCheck $permissionCheck, \Microsoft\Win32\RegistryOptions $registryOptions)
     * @method void DeleteSubKey(string $subkey, bool $throwOnMissingSubKey)
     * @method void DeleteSubKeyTree(string $subkey, bool $throwOnMissingSubKey)
     * @method void DeleteValue(string $name, bool $throwOnMissingValue)
     * @method \Microsoft\Win32\RegistryKey OpenRemoteBaseKey(\Microsoft\Win32\RegistryHive $hKey, string $machineName, \Microsoft\Win32\RegistryView $view)
     * @method \Microsoft\Win32\RegistryKey OpenSubKey(string $name, bool $writable)
     * @method \Microsoft\Win32\RegistryKey OpenSubKey(string $name, \Microsoft\Win32\RegistryKeyPermissionCheck $permissionCheck)
     * @method \Microsoft\Win32\RegistryKey OpenSubKey(string $name, \System\Security\AccessControl\RegistryRights $rights)
     * @method \Microsoft\Win32\RegistryKey OpenSubKey(string $name, \Microsoft\Win32\RegistryKeyPermissionCheck $permissionCheck, \System\Security\AccessControl\RegistryRights $rights)
     * @method \System\Security\AccessControl\RegistrySecurity GetAccessControl(\System\Security\AccessControl\AccessControlSections $includeSections)
     * @method \Microsoft\Win32\RegistryKey FromHandle(\Microsoft\Win32\SafeHandles\SafeRegistryHandle $handle, \Microsoft\Win32\RegistryView $view)
     * @method \System\Object GetValue(string $name, \System\Object $defaultValue)
     * @method \System\Object GetValue(string $name, \System\Object $defaultValue, \Microsoft\Win32\RegistryValueOptions $options)
     * @method void SetValue(string $name, \System\Object $value, \Microsoft\Win32\RegistryValueKind $valueKind)
     */
    /**
     * Writes all the attributes of the specified open registry key into the registry.
     * @return void
     */
    public function Flush() {}

    /**
     * Closes the key and flushes it to disk if its contents have been modified.
     * @return void
     */
    public function Close() {}

    /**
     * Releases all resources used by the current instance of the  class.
     * @return void
     */
    public function Dispose() {}

    /**
     * Creates a new subkey or opens an existing subkey for write access.
     * @param string $subkey The name or path of the subkey to create or open. This string is not case-sensitive.
     * @return \Microsoft\Win32\RegistryKey The newly created subkey, or  if the operation failed. If a zero-length string is specified for , the current  object is returned.
     */
    public function CreateSubKey($subkey) {}

    /**
     * Deletes the specified subkey.
     * @param string $subkey The name of the subkey to delete. This string is not case-sensitive.
     * @return void
     */
    public function DeleteSubKey($subkey) {}

    /**
     * Deletes a subkey and any child subkeys recursively.
     * @param string $subkey The subkey to delete. This string is not case-sensitive.
     * @return void
     */
    public function DeleteSubKeyTree($subkey) {}

    /**
     * Deletes the specified value from this key.
     * @param string $name The name of the value to delete.
     * @return void
     */
    public function DeleteValue($name) {}

    /**
     * Opens a new  that represents the requested key on the local machine with the specified view.
     * @param \Microsoft\Win32\RegistryHive $hKey The HKEY to open.
     * @param \Microsoft\Win32\RegistryView $view The registry view to use.
     * @return \Microsoft\Win32\RegistryKey The requested registry key.
     */
    public static function OpenBaseKey($hKey, $view) {}

    /**
     * Opens a new  that represents the requested key on a remote machine.
     * @param \Microsoft\Win32\RegistryHive $hKey The HKEY to open, from the  enumeration.
     * @param string $machineName The remote machine.
     * @return \Microsoft\Win32\RegistryKey The requested registry key.
     */
    public static function OpenRemoteBaseKey($hKey, $machineName) {}

    /**
     * Retrieves a subkey as read-only.
     * @param string $name The name or path of the subkey to open as read-only.
     * @return \Microsoft\Win32\RegistryKey The subkey requested, or  if the operation failed.
     */
    public function OpenSubKey($name) {}

    /**
     * Returns the access control security for the current registry key.
     * @return \System\Security\AccessControl\RegistrySecurity An object that describes the access control permissions on the registry key represented by the current .
     */
    public function GetAccessControl() {}

    /**
     * Applies Windows access control security to an existing registry key.
     * @param \System\Security\AccessControl\RegistrySecurity $registrySecurity The access control security to apply to the current subkey.
     * @return void
     */
    public function SetAccessControl($registrySecurity) {}

    /**
     * Creates a registry key from a specified handle.
     * @param \Microsoft\Win32\SafeHandles\SafeRegistryHandle $handle The handle to the registry key.
     * @return \Microsoft\Win32\RegistryKey A registry key.
     */
    public static function FromHandle($handle) {}

    /**
     * Retrieves an array of strings that contains all the subkey names.
     * @return array An array of strings that contains the names of the subkeys for the current key.
     */
    public function GetSubKeyNames() {}

    /**
     * Retrieves an array of strings that contains all the value names associated with this key.
     * @return array An array of strings that contains the value names for the current key.
     */
    public function GetValueNames() {}

    /**
     * Retrieves the value associated with the specified name. Returns  if the name/value pair does not exist in the registry.
     * @param string $name The name of the value to retrieve. This string is not case-sensitive.
     * @return \System\Object The value associated with , or  if  is not found.
     */
    public function GetValue($name) {}

    /**
     * Retrieves the registry data type of the value associated with the specified name.
     * @param string $name The name of the value whose registry data type is to be retrieved. This string is not case-sensitive.
     * @return \Microsoft\Win32\RegistryValueKind The registry data type of the value associated with .
     */
    public function GetValueKind($name) {}

    /**
     * Sets the specified name/value pair.
     * @param string $name The name of the value to store.
     * @param \System\Object $value The data to be stored.
     * @return void
     */
    public function SetValue($name, $value) {}

    /**
     * Retrieves a string representation of this key.
     * @return string A string representing the key. If the specified key is invalid (cannot be found) then  is returned.
     */
    public function ToString() {}

}
