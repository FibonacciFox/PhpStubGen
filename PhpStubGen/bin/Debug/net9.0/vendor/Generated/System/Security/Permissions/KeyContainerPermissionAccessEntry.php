<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.KeyContainerPermissionAccessEntry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies access rights for specific key containers. This class cannot be inherited.
 */
class KeyContainerPermissionAccessEntry
{
    /**
     * @var string
     * Gets or sets the name of the key store.
     */
    public $KeyStore;

    /**
     * @var string
     * Gets or sets the provider name.
     */
    public $ProviderName;

    /**
     * @var int
     * Gets or sets the provider type.
     */
    public $ProviderType;

    /**
     * @var string
     * Gets or sets the key container name.
     */
    public $KeyContainerName;

    /**
     * @var int
     * Gets or sets the key specification.
     */
    public $KeySpec;

    /**
     * @var \System\Security\Permissions\KeyContainerPermissionFlags
     * Gets or sets the key container permissions.
     */
    public $Flags;

    /**
     * Determines whether the specified  object is equal to the current instance.
     * @param \System\Object $o The  object to compare with the current instance.
     * @return bool if the specified  is equal to the current  object; otherwise, .
     */
    public function Equals($o) {}

    /**
     * Gets a hash code for the current instance that is suitable for use in hashing algorithms and data structures such as a hash table.
     * @return int A hash code for the current  object.
     */
    public function GetHashCode() {}

}
