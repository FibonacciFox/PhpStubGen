<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.AccessRule
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a combination of a user's identity, an access mask, and an access control type (allow or deny). An  object also contains information about the how the rule is inherited by child objects and how that inheritance is propagated.
 */
abstract class AccessRule extends \System\Security\AccessControl\AuthorizationRule
{
    /**
     * @var \System\Security\AccessControl\AccessControlType
     * Gets the  value associated with this  object.
     */
    public $AccessControlType;

}
