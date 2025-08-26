<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.ResourcePermissionBaseEntry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the smallest unit of a code access security permission set.
 */
class ResourcePermissionBaseEntry
{
    /**
     * @var int
     * Gets an integer representation of the access level enumeration value.
     */
    public $PermissionAccess;

    /**
     * @var array
     * Gets an array of strings that identify the resource you are protecting.
     */
    public $PermissionAccessPath;

}
