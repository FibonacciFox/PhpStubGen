<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.AuditRule
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a combination of a user's identity and an access mask. An  object also contains information about how the rule is inherited by child objects, how that inheritance is propagated, and for what conditions it is audited.
 */
abstract class AuditRule extends \System\Security\AccessControl\AuthorizationRule
{
    /**
     * @var \System\Security\AccessControl\AuditFlags
     * Gets the audit flags for this audit rule.
     */
    public $AuditFlags;

}
