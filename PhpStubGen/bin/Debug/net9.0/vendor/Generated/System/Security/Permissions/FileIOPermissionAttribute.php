<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.FileIOPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security. This class cannot be inherited.
 */
class FileIOPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var string
     * Gets or sets read access for the file or directory specified by the string value.
     */
    public $Read;

    /**
     * @var string
     * Gets or sets write access for the file or directory specified by the string value.
     */
    public $Write;

    /**
     * @var string
     * Gets or sets append access for the file or directory that is specified by the string value.
     */
    public $Append;

    /**
     * @var string
     * Gets or sets the file or directory to which to grant path discovery.
     */
    public $PathDiscovery;

    /**
     * @var string
     * Gets or sets the file or directory in which access control information can be viewed.
     */
    public $ViewAccessControl;

    /**
     * @var string
     * Gets or sets the file or directory in which access control information can be changed.
     */
    public $ChangeAccessControl;

    /**
     * @var string
     * Gets or sets full access for the file or directory that is specified by the string value.
     */
    public $All;

    /**
     * @var string
     * Gets or sets the file or directory in which file data can be viewed and modified.
     */
    public $ViewAndModify;

    /**
     * @var \System\Security\Permissions\FileIOPermissionAccess
     * Gets or sets the permitted access to all files.
     */
    public $AllFiles;

    /**
     * @var \System\Security\Permissions\FileIOPermissionAccess
     * Gets or sets the permitted access to all local files.
     */
    public $AllLocalFiles;

    /**
     * Creates and returns a new .
     * @return \System\Security\IPermission A  that corresponds to this attribute.
     */
    public function CreatePermission() {}

}
