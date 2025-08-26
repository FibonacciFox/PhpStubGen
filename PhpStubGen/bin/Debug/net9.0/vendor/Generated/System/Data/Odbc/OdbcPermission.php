<?php
declare(strict_types=1);

namespace System\Data\Odbc;

/**
 * Stub generated from .NET type System.Data.Odbc.OdbcPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Enables the .NET Framework Data Provider for ODBC to help make sure that a user has a security level sufficient to access an ODBC data source. This class cannot be inherited.
 */
class OdbcPermission extends \System\Data\Common\DBDataPermission
{
    /**
     * Adds access for the specified connection string to the existing state of the permission.
     * @param string $connectionString A permitted connection string.
     * @param string $restrictions String that identifies connection string parameters that are allowed or disallowed.
     * @param \System\Data\KeyRestrictionBehavior $behavior One of the  values.
     * @return void
     */
    public function Add($connectionString, $restrictions, $behavior) {}

    /**
     * Returns the  as an .
     * @return \System\Security\IPermission A copy of the current permission object.
     */
    public function Copy() {}

}
