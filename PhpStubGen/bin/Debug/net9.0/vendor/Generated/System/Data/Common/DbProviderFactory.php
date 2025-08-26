<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.DbProviderFactory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DbProviderFactory
{
    /**
     * @var bool
     */
    public $CanCreateBatch;

    /**
     * @var bool
     */
    public $CanCreateDataSourceEnumerator;

    /**
     * @var bool
     */
    public $CanCreateDataAdapter;

    /**
     * @var bool
     */
    public $CanCreateCommandBuilder;

    /**
     * @return \System\Data\Common\DbBatch
     */
    public function CreateBatch() {}

    /**
     * @return \System\Data\Common\DbBatchCommand
     */
    public function CreateBatchCommand() {}

    /**
     * @return \System\Data\Common\DbCommand
     */
    public function CreateCommand() {}

    /**
     * @return \System\Data\Common\DbCommandBuilder
     */
    public function CreateCommandBuilder() {}

    /**
     * @return \System\Data\Common\DbConnection
     */
    public function CreateConnection() {}

    /**
     * @return \System\Data\Common\DbConnectionStringBuilder
     */
    public function CreateConnectionStringBuilder() {}

    /**
     * @return \System\Data\Common\DbDataAdapter
     */
    public function CreateDataAdapter() {}

    /**
     * @return \System\Data\Common\DbParameter
     */
    public function CreateParameter() {}

    /**
     * @return \System\Data\Common\DbDataSourceEnumerator
     */
    public function CreateDataSourceEnumerator() {}

    /**
     * @param string $connectionString
     * @return \System\Data\Common\DbDataSource
     */
    public function CreateDataSource($connectionString) {}

}
