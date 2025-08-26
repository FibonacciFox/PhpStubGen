<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.SecurityAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class SecurityAttribute extends \System\Attribute
{
    /**
     * @var \System\Security\Permissions\SecurityAction
     */
    public $Action;

    /**
     * @var bool
     */
    public $Unrestricted;

    /**
     * @return \System\Security\IPermission
     */
    public function CreatePermission() {}

}
