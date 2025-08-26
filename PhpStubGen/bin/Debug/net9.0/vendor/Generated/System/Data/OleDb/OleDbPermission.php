<?php
declare(strict_types=1);

namespace System\Data\OleDb;

/**
 * Stub generated from .NET type System.Data.OleDb.OleDbPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Enables the .NET Framework Data Provider for OLE DB to help make sure that a user has a security level sufficient to access an OLE DB data source.
 */
class OleDbPermission extends \System\Data\Common\DBDataPermission
{
    /**
     * @var string
     * This property has been marked as obsolete. Setting this property will have no effect.
     */
    public $Provider;

    /**
     * Returns the  as an .
     * @return \System\Security\IPermission A copy of the current permission object.
     */
    public function Copy() {}

}
