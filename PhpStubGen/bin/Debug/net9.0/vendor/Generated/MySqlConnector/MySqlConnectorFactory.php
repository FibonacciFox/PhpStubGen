<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlConnectorFactory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An implementation of  that creates MySqlConnector objects.
 */
class MySqlConnectorFactory extends \System\Data\Common\DbProviderFactory
{
    /**
     * @var bool
     * Returns false.
     */
    public $CanCreateDataSourceEnumerator;

    /**
     * @var bool
     * Returns true.
     */
    public $CanCreateCommandBuilder;

    /**
     * @var bool
     * Returns true.
     */
    public $CanCreateDataAdapter;

    /**
     * @var bool
     * Returns true.
     */
    public $CanCreateBatch;

    /**
     * Creates a new  object.
     * @return \System\Data\Common\DbCommand
     */
    public function CreateCommand() {}

    /**
     * Creates a new  object.
     * @return \System\Data\Common\DbConnection
     */
    public function CreateConnection() {}

    /**
     * Creates a new  object.
     * @return \System\Data\Common\DbConnectionStringBuilder
     */
    public function CreateConnectionStringBuilder() {}

    /**
     * Creates a new  object.
     * @return \System\Data\Common\DbParameter
     */
    public function CreateParameter() {}

    /**
     * Creates a new  object.
     * @return \System\Data\Common\DbCommandBuilder
     */
    public function CreateCommandBuilder() {}

    /**
     * Creates a new  object.
     * @return \System\Data\Common\DbDataAdapter
     */
    public function CreateDataAdapter() {}

    /**
     * Creates a new  object.
     * @return \System\Data\Common\DbBatch
     */
    public function CreateBatch() {}

    /**
     * Creates a new  object.
     * @return \System\Data\Common\DbBatchCommand
     */
    public function CreateBatchCommand() {}

}
