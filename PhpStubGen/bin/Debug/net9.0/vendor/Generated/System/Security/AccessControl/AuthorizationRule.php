<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.AuthorizationRule
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Determines access to securable objects. The derived classes  and  offer specializations for access and audit functionality.
 */
abstract class AuthorizationRule
{
    /**
     * @var \System\Security\Principal\IdentityReference
     * Gets the  to which this rule applies.
     */
    public $IdentityReference;

    /**
     * @var bool
     * Gets a value indicating whether this rule is explicitly set or is inherited from a parent container object.
     */
    public $IsInherited;

    /**
     * @var \System\Security\AccessControl\InheritanceFlags
     * Gets the value of flags that determine how this rule is inherited by child objects.
     */
    public $InheritanceFlags;

    /**
     * @var \System\Security\AccessControl\PropagationFlags
     * Gets the value of the propagation flags, which determine how inheritance of this rule is propagated to child objects. This property is significant only when the value of the  enumeration is not .
     */
    public $PropagationFlags;

}
