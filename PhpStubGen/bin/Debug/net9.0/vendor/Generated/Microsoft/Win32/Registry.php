<?php
declare(strict_types=1);

namespace Microsoft\Win32;

/**
 * Stub generated from .NET type Microsoft.Win32.Registry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides  objects that represent the root keys in the Windows registry, and  methods to access key/value pairs.
 */
abstract class Registry
{
    /**
     * @method void SetValue(string $keyName, string $valueName, \System\Object $value, \Microsoft\Win32\RegistryValueKind $valueKind)
     */
    /**
     * Retrieves the value associated with the specified name, in the specified registry key. If the name is not found in the specified key, returns a default value that you provide, or  if the specified key does not exist.
     * @param string $keyName The full registry path of the key, beginning with a valid registry root, such as "HKEY_CURRENT_USER".
     * @param string $valueName The name of the name/value pair.
     * @param \System\Object $defaultValue The value to return if  does not exist.
     * @return \System\Object if the subkey specified by  does not exist; otherwise, the value associated with , or  if  is not found.
     */
    public static function GetValue($keyName, $valueName, $defaultValue) {}

    /**
     * Sets the specified name/value pair on the specified registry key. If the specified key does not exist, it is created.
     * @param string $keyName The full registry path of the key, beginning with a valid registry root, such as "HKEY_CURRENT_USER".
     * @param string $valueName The name of the name/value pair.
     * @param \System\Object $value The value to be stored.
     * @return void
     */
    public static function SetValue($keyName, $valueName, $value) {}

}
