<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.DBDataPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Associates a security action with a custom security attribute.
 */
abstract class DBDataPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var bool
     * Gets or sets a value indicating whether a blank password is allowed.
     */
    public $AllowBlankPassword;

    /**
     * @var string
     * Gets or sets a permitted connection string.
     */
    public $ConnectionString;

    /**
     * @var \System\Data\KeyRestrictionBehavior
     * Identifies whether the list of connection string parameters identified by the  property are the only connection string parameters allowed.
     */
    public $KeyRestrictionBehavior;

    /**
     * @var string
     * Gets or sets connection string parameters that are allowed or disallowed.
     */
    public $KeyRestrictions;

    /**
     * Identifies whether the attribute should serialize the connection string.
     * @return bool if the attribute should serialize the connection string; otherwise .
     */
    public function ShouldSerializeConnectionString() {}

    /**
     * Identifies whether the attribute should serialize the set of key restrictions.
     * @return bool if the attribute should serialize the set of key restrictions; otherwise .
     */
    public function ShouldSerializeKeyRestrictions() {}

}
