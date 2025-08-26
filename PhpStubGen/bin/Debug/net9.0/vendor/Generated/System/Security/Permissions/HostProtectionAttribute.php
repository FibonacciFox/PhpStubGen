<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.HostProtectionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows the use of declarative security actions to determine host protection requirements. This class cannot be inherited.
 */
class HostProtectionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var bool
     * Gets or sets a value indicating whether external process management is exposed.
     */
    public $ExternalProcessMgmt;

    /**
     * @var bool
     * Gets or sets a value indicating whether external threading is exposed.
     */
    public $ExternalThreading;

    /**
     * @var bool
     * Gets or sets a value indicating whether resources might leak memory if the operation is terminated.
     */
    public $MayLeakOnAbort;

    /**
     * @var \System\Security\Permissions\HostProtectionResource
     * Gets or sets flags specifying categories of functionality that are potentially harmful to the host.
     */
    public $Resources;

    /**
     * @var bool
     * Gets or sets a value indicating whether the security infrastructure is exposed.
     */
    public $SecurityInfrastructure;

    /**
     * @var bool
     * Gets or sets a value indicating whether self-affecting process management is exposed.
     */
    public $SelfAffectingProcessMgmt;

    /**
     * @var bool
     * Gets or sets a value indicating whether self-affecting threading is exposed.
     */
    public $SelfAffectingThreading;

    /**
     * @var bool
     * Gets or sets a value indicating whether shared state is exposed.
     */
    public $SharedState;

    /**
     * @var bool
     * Gets or sets a value indicating whether synchronization is exposed.
     */
    public $Synchronization;

    /**
     * @var bool
     * Gets or sets a value indicating whether the user interface is exposed.
     */
    public $UI;

    /**
     * Creates and returns a new host protection permission.
     * @return \System\Security\IPermission An  that corresponds to the current attribute.
     */
    public function CreatePermission() {}

}
