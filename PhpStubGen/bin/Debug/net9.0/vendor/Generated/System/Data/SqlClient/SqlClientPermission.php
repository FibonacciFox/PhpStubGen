<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlClientPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Enables the .NET Framework Data Provider for SQL Server to help make sure that a user has a security level sufficient to access a data source.
 */
class SqlClientPermission extends \System\Data\Common\DBDataPermission
{
    /**
     * Adds a new connection string and a set of restricted keywords to the  object.
     * @param string $connectionString The connection string.
     * @param string $restrictions The key restrictions.
     * @param \System\Data\KeyRestrictionBehavior $behavior One of the  enumerations.
     * @return void
     */
    public function Add($connectionString, $restrictions, $behavior) {}

    /**
     * Returns the  as an .
     * @return \System\Security\IPermission A copy of the current permission object.
     */
    public function Copy() {}

}
