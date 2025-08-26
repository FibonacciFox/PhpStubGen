<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.CommonObjectSecurity
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Controls access to objects without direct manipulation of access control lists (ACLs). This class is the abstract base class for the  class.
 */
abstract class CommonObjectSecurity extends \System\Security\AccessControl\ObjectSecurity
{
    /**
     * Gets a collection of the access rules associated with the specified security identifier.
     * @param bool $includeExplicit to include access rules explicitly set for the object.
     * @param bool $includeInherited to include inherited access rules.
     * @param \System\Type $targetType Specifies whether the security identifier for which to retrieve access rules is of type  or type . The value of this parameter must be a type that can be translated to  the  type.
     * @return \System\Security\AccessControl\AuthorizationRuleCollection The collection of access rules associated with the specified  object.
     */
    public function GetAccessRules($includeExplicit, $includeInherited, $targetType) {}

    /**
     * Gets a collection of the audit rules associated with the specified security identifier.
     * @param bool $includeExplicit to include audit rules explicitly set for the object.
     * @param bool $includeInherited to include inherited audit rules.
     * @param \System\Type $targetType The security identifier for which to retrieve audit rules. This must be an object that can be cast as a  object.
     * @return \System\Security\AccessControl\AuthorizationRuleCollection The collection of audit rules associated with the specified  object.
     */
    public function GetAuditRules($includeExplicit, $includeInherited, $targetType) {}

}
