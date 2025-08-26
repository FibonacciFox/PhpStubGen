<?php
declare(strict_types=1);

namespace System\Data;

/**
 * Stub generated from .NET type System.Data.IDbCommand
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IDbCommand extends \System\IDisposable
{
    /**
     * @property \System\Data\IDbConnection $Connection
     * @property \System\Data\IDbTransaction $Transaction
     * @property string $CommandText
     * @property int $CommandTimeout
     * @property \System\Data\CommandType $CommandType
     * @property \System\Data\IDataParameterCollection $Parameters
     * @property \System\Data\UpdateRowSource $UpdatedRowSource
     */
    /**
     * @return void
     */
    public function Prepare();

    /**
     * @return void
     */
    public function Cancel();

    /**
     * @return \System\Data\IDbDataParameter
     */
    public function CreateParameter();

    /**
     * @return int
     */
    public function ExecuteNonQuery();

    /**
     * @return \System\Data\IDataReader
     */
    public function ExecuteReader();

    /**
     * @return \System\Object
     */
    public function ExecuteScalar();

    /**
     * @method \System\Data\IDataReader ExecuteReader(\System\Data\CommandBehavior $behavior)
     */
}
