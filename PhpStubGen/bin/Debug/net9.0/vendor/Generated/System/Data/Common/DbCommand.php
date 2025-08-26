<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.DbCommand
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DbCommand extends \System\ComponentModel\Component implements \System\Data\IDbCommand, \System\IAsyncDisposable
{
    /**
     * @var string
     */
    public $CommandText;

    /**
     * @var int
     */
    public $CommandTimeout;

    /**
     * @var \System\Data\CommandType
     */
    public $CommandType;

    /**
     * @var \System\Data\Common\DbConnection
     */
    public $Connection;

    /**
     * @var bool
     */
    public $DesignTimeVisible;

    /**
     * @var \System\Data\Common\DbParameterCollection
     */
    public $Parameters;

    /**
     * @var \System\Data\Common\DbTransaction
     */
    public $Transaction;

    /**
     * @var \System\Data\UpdateRowSource
     */
    public $UpdatedRowSource;

    /**
     * @method \System\Data\Common\DbDataReader ExecuteReader(\System\Data\CommandBehavior $behavior)
     */
    /**
     * @return void
     */
    public function Cancel() {}

    /**
     * @return \System\Data\Common\DbParameter
     */
    public function CreateParameter() {}

    /**
     * @return int
     */
    public function ExecuteNonQuery() {}

    /**
     * @return \System\Data\Common\DbDataReader
     */
    public function ExecuteReader() {}

    /**
     * @return \System\Object
     */
    public function ExecuteScalar() {}

    /**
     * @return void
     */
    public function Prepare() {}

    /**
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \System\Threading\Tasks\Task
     */
    public function PrepareAsync($cancellationToken = null) {}

    /**
     * @return \System\Threading\Tasks\ValueTask
     */
    public function DisposeAsync() {}

    /**
     * @return \System\Data\IDbConnection
     */
    public function get_Connection() {}

    /**
     * @param \System\Data\IDbConnection $value
     * @return void
     */
    public function set_Connection($value) {}

    /**
     * @return \System\Data\IDbTransaction
     */
    public function get_Transaction() {}

    /**
     * @param \System\Data\IDbTransaction $value
     * @return void
     */
    public function set_Transaction($value) {}

    /**
     * @return string
     */
    public function get_CommandText() {}

    /**
     * @param string $value
     * @return void
     */
    public function set_CommandText($value) {}

    /**
     * @return int
     */
    public function get_CommandTimeout() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_CommandTimeout($value) {}

    /**
     * @return \System\Data\CommandType
     */
    public function get_CommandType() {}

    /**
     * @param \System\Data\CommandType $value
     * @return void
     */
    public function set_CommandType($value) {}

    /**
     * @return \System\Data\IDataParameterCollection
     */
    public function get_Parameters() {}

    /**
     * @return \System\Data\UpdateRowSource
     */
    public function get_UpdatedRowSource() {}

    /**
     * @param \System\Data\UpdateRowSource $value
     * @return void
     */
    public function set_UpdatedRowSource($value) {}

}
