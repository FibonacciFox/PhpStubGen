<?php
declare(strict_types=1);

namespace System\Transactions;

/**
 * Stub generated from .NET type System.Transactions.DistributedTransactionPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security. This class cannot be inherited.
 */
class DistributedTransactionPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var bool
     * Gets or sets a value indicating whether full (unrestricted) permission to the resource protected by the attribute is declared.
     */
    public $Unrestricted;

    /**
     * Creates a permission object that can then be serialized into binary form and persistently stored along with the  in an assembly's metadata.
     * @return \System\Security\IPermission A serializable permission object.
     */
    public function CreatePermission() {}

}
