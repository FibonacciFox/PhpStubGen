<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.RegistryAuditRule
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a set of access rights to be audited for a user or group. This class cannot be inherited.
 */
class RegistryAuditRule extends \System\Security\AccessControl\AuditRule
{
    /**
     * @var \System\Security\AccessControl\RegistryRights
     * Gets the access rights affected by the audit rule.
     */
    public $RegistryRights;

}
