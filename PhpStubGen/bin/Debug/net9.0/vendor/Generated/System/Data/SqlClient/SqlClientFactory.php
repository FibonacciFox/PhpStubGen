<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlClientFactory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a set of methods for creating instances of the  provider's implementation of the data source classes.
 */
class SqlClientFactory extends \System\Data\Common\DbProviderFactory
{
    /**
     * Returns a strongly typed  instance.
     * @return \System\Data\Common\DbCommand A new strongly typed instance of .
     */
    public function CreateCommand() {}

    /**
     * Returns a strongly typed  instance.
     * @return \System\Data\Common\DbCommandBuilder A new strongly typed instance of .
     */
    public function CreateCommandBuilder() {}

    /**
     * Returns a strongly typed  instance.
     * @return \System\Data\Common\DbConnection A new strongly typed instance of .
     */
    public function CreateConnection() {}

    /**
     * Returns a strongly typed  instance.
     * @return \System\Data\Common\DbConnectionStringBuilder A new strongly typed instance of .
     */
    public function CreateConnectionStringBuilder() {}

    /**
     * Returns a strongly typed  instance.
     * @return \System\Data\Common\DbDataAdapter A new strongly typed instance of .
     */
    public function CreateDataAdapter() {}

    /**
     * Returns a strongly typed  instance.
     * @return \System\Data\Common\DbParameter A new strongly typed instance of .
     */
    public function CreateParameter() {}

}
