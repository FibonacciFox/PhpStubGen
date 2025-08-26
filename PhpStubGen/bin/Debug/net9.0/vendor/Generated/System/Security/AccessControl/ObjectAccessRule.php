<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.ObjectAccessRule
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a combination of a user's identity, an access mask, and an access control type (allow or deny). An  object also contains information about the type of object to which the rule applies, the type of child object that can inherit the rule, how the rule is inherited by child objects, and how that inheritance is propagated.
 */
abstract class ObjectAccessRule extends \System\Security\AccessControl\AccessRule
{
    /**
     * @var \System\Guid
     * Gets the type of object to which the  applies.
     */
    public $ObjectType;

    /**
     * @var \System\Guid
     * Gets the type of child object that can inherit the  object.
     */
    public $InheritedObjectType;

    /**
     * @var \System\Security\AccessControl\ObjectAceFlags
     * Gets flags that specify if the  and  properties of the  object contain valid values.
     */
    public $ObjectFlags;

}
