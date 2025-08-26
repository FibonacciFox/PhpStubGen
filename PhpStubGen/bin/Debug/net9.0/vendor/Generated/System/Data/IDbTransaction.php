<?php
declare(strict_types=1);

namespace System\Data;

/**
 * Stub generated from .NET type System.Data.IDbTransaction
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IDbTransaction extends \System\IDisposable
{
    /**
     * @property \System\Data\IDbConnection $Connection
     * @property \System\Data\IsolationLevel $IsolationLevel
     */
    /**
     * @return void
     */
    public function Commit();

    /**
     * @return void
     */
    public function Rollback();

}
