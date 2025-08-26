<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.PermissionSetAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for a  to be applied to code using declarative security. This class cannot be inherited.
 */
class PermissionSetAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var string
     * Gets or sets a file containing the XML representation of a custom permission set to be declared.
     */
    public $File;

    /**
     * @var string
     * Gets or sets the hexadecimal representation of the XML encoded permission set.
     */
    public $Hex;

    /**
     * @var string
     * Gets or sets the name of the permission set.
     */
    public $Name;

    /**
     * @var bool
     * Gets or sets a value indicating whether the file specified by  is Unicode or ASCII encoded.
     */
    public $UnicodeEncoded;

    /**
     * @var string
     * Gets or sets the XML representation of a permission set.
     */
    public $XML;

    /**
     * This method is not used.
     * @return \System\Security\IPermission A null reference ( in Visual Basic) in all cases.
     */
    public function CreatePermission() {}

    /**
     * Creates and returns a new permission set based on this permission set attribute object.
     * @return \System\Security\PermissionSet A new permission set.
     */
    public function CreatePermissionSet() {}

}
