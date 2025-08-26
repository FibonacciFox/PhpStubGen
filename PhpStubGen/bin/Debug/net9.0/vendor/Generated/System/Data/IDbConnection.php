<?php
declare(strict_types=1);

namespace System\Data;

/**
 * Stub generated from .NET type System.Data.IDbConnection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IDbConnection extends \System\IDisposable
{
    /**
     * @property string $ConnectionString
     * @property int $ConnectionTimeout
     * @property string $Database
     * @property \System\Data\ConnectionState $State
     */
    /**
     * @return \System\Data\IDbTransaction
     */
    public function BeginTransaction();

    /**
     * @return void
     */
    public function Close();

    /**
     * @param string $databaseName
     * @return void
     */
    public function ChangeDatabase($databaseName);

    /**
     * @return \System\Data\IDbCommand
     */
    public function CreateCommand();

    /**
     * @return void
     */
    public function Open();

    /**
     * @method \System\Data\IDbTransaction BeginTransaction(\System\Data\IsolationLevel $il)
     */
}
