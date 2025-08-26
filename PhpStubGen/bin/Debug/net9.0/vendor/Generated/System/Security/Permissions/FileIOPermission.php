<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.FileIOPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Controls the ability to access files and folders. This class cannot be inherited.
 */
class FileIOPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * @var \System\Security\Permissions\FileIOPermissionAccess
     * Gets or sets the permitted access to all files.
     */
    public $AllFiles;

    /**
     * @var \System\Security\Permissions\FileIOPermissionAccess
     * Gets or sets the permitted access to all local files.
     */
    public $AllLocalFiles;

    /**
     * @method void AddPathList(\System\Security\Permissions\FileIOPermissionAccess $access, array $pathList)
     * @method void SetPathList(\System\Security\Permissions\FileIOPermissionAccess $access, array $pathList)
     */
    /**
     * Adds access for the specified file or directory to the existing state of the permission.
     * @param \System\Security\Permissions\FileIOPermissionAccess $access A bitwise combination of the  values.
     * @param string $path The absolute path of a file or directory.
     * @return void
     */
    public function AddPathList($access, $path) {}

    /**
     * Creates and returns an identical copy of the current permission.
     * @return \System\Security\IPermission A copy of the current permission.
     */
    public function Copy() {}

    /**
     * Determines whether the specified  object is equal to the current .
     * @param \System\Object $o The  object to compare with the current .
     * @return bool if the specified  is equal to the current  object; otherwise, .
     */
    public function Equals($o) {}

    /**
     * Reconstructs a permission with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $esd The XML encoding used to reconstruct the permission.
     * @return void
     */
    public function FromXml($esd) {}

    /**
     * Gets a hash code for the  object that is suitable for use in hashing algorithms and data structures such as a hash table.
     * @return int A hash code for the current  object.
     */
    public function GetHashCode() {}

    /**
     * Gets all files and directories with the specified .
     * @param \System\Security\Permissions\FileIOPermissionAccess $access One of the  values that represents a single type of file access.
     * @return array An array containing the paths of the files and directories to which access specified by the  parameter is granted.
     */
    public function GetPathList($access) {}

    /**
     * Creates and returns a permission that is the intersection of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to intersect with the current permission. It must be the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the intersection of the current permission and the specified permission. This new permission is  if the intersection is empty.
     */
    public function Intersect($target) {}

    /**
     * Determines whether the current permission is a subset of the specified permission.
     * @param \System\Security\IPermission $target A permission that is to be tested for the subset relationship. This permission must be the same type as the current permission.
     * @return bool if the current permission is a subset of the specified permission; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Returns a value indicating whether the current permission is unrestricted.
     * @return bool if the current permission is unrestricted; otherwise, .
     */
    public function IsUnrestricted() {}

    /**
     * Sets the specified access to the specified file or directory, replacing the existing state of the permission.
     * @param \System\Security\Permissions\FileIOPermissionAccess $access A bitwise combination of the  values.
     * @param string $path The absolute path of the file or directory.
     * @return void
     */
    public function SetPathList($access, $path) {}

    /**
     * Creates an XML encoding of the permission and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the permission, including any state information.
     */
    public function ToXml() {}

    /**
     * Creates a permission that is the union of the current permission and the specified permission.
     * @param \System\Security\IPermission $other A permission to combine with the current permission. It must be the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the union of the current permission and the specified permission.
     */
    public function Union($other) {}

}
