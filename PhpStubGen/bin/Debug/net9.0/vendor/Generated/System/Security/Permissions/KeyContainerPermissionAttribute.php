<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.KeyContainerPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security. This class cannot be inherited.
 */
class KeyContainerPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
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
     * Gets or sets the name of the key container.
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
     * Creates and returns a new .
     * @return \System\Security\IPermission A  that corresponds to the attribute.
     */
    public function CreatePermission() {}

}
