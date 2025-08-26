<?php
declare(strict_types=1);

namespace Peachpie\Library\MySql;

/**
 * Stub generated from .NET type Peachpie.Library.MySql.MySqlExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Helper MySql methods.
 */
abstract class MySqlExtensions
{
    /**
     * @method \Pchp\Library\Database\ConnectionResource ValidConnection(\Pchp\Core\Context $ctx, \Pchp\Core\PhpResource $link)
     */
    /**
     * Whether the column is typed as unsigned integer.
     * @param \MySqlConnector\MySqlDbColumn $col
     * @return bool
     */
    public static function IsUnsigned($col) {}

    /**
     * True for any blob type.
     * @param \MySqlConnector\MySqlDbColumn $col
     * @return bool
     */
    public static function IsBlob($col) {}

    /**
     * True for any numeric type.
     * @param \MySqlConnector\MySqlDbColumn $col
     * @return bool
     */
    public static function IsNumeric($col) {}

    /**
     * Returns underlying connection of given .
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link Reference to  object.
     * @return \Pchp\Library\Database\ConnectionResource MySql connection resource or null if there is no connection.
     */
    public static function ValidConnection($link) {}

    /**
     * Casts or unwraps given  to .
     * @param \System\Data\IDbCommand $command
     * @return \MySqlConnector\MySqlCommand might be wrapped into another class (usually DB profiler class like MiniProfiler).
     */
    public static function AsMySqlCommand($command) {}

    /**
     * Casts or unwraps given  to .
     * @param \System\Data\IDataReader $reader
     * @return \MySqlConnector\MySqlDataReader might be wrapped into another class (usually DB profiler class like MiniProfiler).
     */
    public static function AsMySqlDataReader($reader) {}

    /**
     * Casts or unwraps given  to .
     * @param \System\Data\IDbConnection $connection
     * @return \MySqlConnector\MySqlConnection might be wrapped into another class (usually DB profiler class like MiniProfiler).
     */
    public static function AsMySqlConnection($connection) {}

    /**
     * Returns the last insert ID from the MySqlCommand, eventually using the underlying MySqlCommand of another IDbCommand.
     * @param \System\Data\IDbCommand $command Generic  to work with
     * @return int Last insert ID
     */
    public static function LastInsertedId($command) {}

}
