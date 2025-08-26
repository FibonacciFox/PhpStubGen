<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.ReflectionPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security.
 */
class ReflectionPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var \System\Security\Permissions\ReflectionPermissionFlag
     * Gets or sets the current allowed uses of reflection.
     */
    public $Flags;

    /**
     * @var bool
     * Gets or sets a value that indicates whether invocation of operations on non-public members is allowed.
     */
    public $MemberAccess;

    /**
     * @var bool
     * Gets or sets a value that indicates whether use of certain features in , such as emitting debug symbols, is allowed.
     */
    public $ReflectionEmit;

    /**
     * @var bool
     * Gets or sets a value that indicates whether restricted invocation of non-public members is allowed. Restricted invocation means that the grant set of the assembly that contains the non-public member that is being invoked must be equal to, or a subset of, the grant set of the invoking assembly.
     */
    public $RestrictedMemberAccess;

    /**
     * @var bool
     * Gets or sets a value that indicates whether reflection on members that are not visible is allowed.
     */
    public $TypeInformation;

    /**
     * Creates and returns a new .
     * @return \System\Security\IPermission A  that corresponds to this attribute.
     */
    public function CreatePermission() {}

}
