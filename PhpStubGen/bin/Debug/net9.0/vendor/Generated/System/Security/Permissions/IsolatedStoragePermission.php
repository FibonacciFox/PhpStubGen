<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.IsolatedStoragePermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents access to generic isolated storage capabilities.
 */
abstract class IsolatedStoragePermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * @var int
     * Gets or sets the quota on the overall size of each user's total store.
     */
    public $UserQuota;

    /**
     * @var \System\Security\Permissions\IsolatedStorageContainment
     * Gets or sets the type of isolated storage containment allowed.
     */
    public $UsageAllowed;

    /**
     * Returns a value indicating whether the current permission is unrestricted.
     * @return bool if the current permission is unrestricted; otherwise, .
     */
    public function IsUnrestricted() {}

    /**
     * Creates an XML encoding of the permission and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the permission, including any state information.
     */
    public function ToXml() {}

    /**
     * Reconstructs a permission with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $esd The XML encoding to use to reconstruct the permission.
     * @return void
     */
    public function FromXml($esd) {}

}
