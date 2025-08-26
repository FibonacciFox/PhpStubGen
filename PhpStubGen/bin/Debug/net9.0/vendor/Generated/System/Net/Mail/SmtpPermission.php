<?php
declare(strict_types=1);

namespace System\Net\Mail;

/**
 * Stub generated from .NET type System.Net.Mail.SmtpPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Controls access to Simple Mail Transport Protocol (SMTP) servers.
 */
class SmtpPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * @var \System\Net\Mail\SmtpAccess
     * Gets the level of access to SMTP servers controlled by the permission.
     */
    public $Access;

    /**
     * Adds the specified access level value to the permission.
     * @param \System\Net\Mail\SmtpAccess $access One of the  values.
     * @return void
     */
    public function AddPermission($access) {}

    /**
     * Creates and returns an identical copy of the current permission.
     * @return \System\Security\IPermission An  that is identical to the current permission.
     */
    public function Copy() {}

    /**
     * Sets the state of the permission using the specified XML encoding.
     * @param \System\Security\SecurityElement $securityElement The XML encoding to use to set the state of the current permission.
     * @return void
     */
    public function FromXml($securityElement) {}

    /**
     * Creates and returns a permission that is the intersection of the current permission and the specified permission.
     * @param \System\Security\IPermission $target An  to intersect with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission An  that represents the intersection of the current permission and the specified permission. Returns  if the intersection is empty or  is .
     */
    public function Intersect($target) {}

    /**
     * Returns a value indicating whether the current permission is a subset of the specified permission.
     * @param \System\Security\IPermission $target An  that is to be tested for the subset relationship. This permission must be of the same type as the current permission.
     * @return bool if the current permission is a subset of the specified permission; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Returns a value indicating whether the current permission is unrestricted.
     * @return bool if the current permission is unrestricted; otherwise, .
     */
    public function IsUnrestricted() {}

    /**
     * Creates an XML encoding of the state of the permission.
     * @return \System\Security\SecurityElement A  that contains an XML encoding of the current permission.
     */
    public function ToXml() {}

    /**
     * Creates a permission that is the union of the current permission and the specified permission.
     * @param \System\Security\IPermission $target An  to combine with the current permission.
     * @return \System\Security\IPermission A new  permission that represents the union of the current permission and the specified permission.
     */
    public function Union($target) {}

}
