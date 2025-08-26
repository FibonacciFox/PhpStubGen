<?php
declare(strict_types=1);

namespace System\Net\Mail;

/**
 * Stub generated from .NET type System.Net.Mail.SmtpPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Controls access to Simple Mail Transport Protocol (SMTP) servers.
 */
class SmtpPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var string
     * Gets or sets the level of access to SMTP servers controlled by the attribute.
     */
    public $Access;

    /**
     * Creates a permission object that can be stored with the  in an assembly's metadata.
     * @return \System\Security\IPermission An  instance.
     */
    public function CreatePermission() {}

}
