<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.StorePermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security. This class cannot be inherited.
 */
class StorePermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var \System\Security\Permissions\StorePermissionFlags
     * Gets or sets the store permissions.
     */
    public $Flags;

    /**
     * @var bool
     * Gets or sets a value indicating whether the code is permitted to create a store.
     */
    public $CreateStore;

    /**
     * @var bool
     * Gets or sets a value indicating whether the code is permitted to delete a store.
     */
    public $DeleteStore;

    /**
     * @var bool
     * Gets or sets a value indicating whether the code is permitted to enumerate stores.
     */
    public $EnumerateStores;

    /**
     * @var bool
     * Gets or sets a value indicating whether the code is permitted to open a store.
     */
    public $OpenStore;

    /**
     * @var bool
     * Gets or sets a value indicating whether the code is permitted to add to a store.
     */
    public $AddToStore;

    /**
     * @var bool
     * Gets or sets a value indicating whether the code is permitted to remove a certificate from a store.
     */
    public $RemoveFromStore;

    /**
     * @var bool
     * Gets or sets a value indicating whether the code is permitted to enumerate the certificates in a store.
     */
    public $EnumerateCertificates;

    /**
     * Creates and returns a new .
     * @return \System\Security\IPermission A  that corresponds to the attribute.
     */
    public function CreatePermission() {}

}
