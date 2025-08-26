<?php
declare(strict_types=1);

namespace MySqlConnector\Core;

/**
 * Stub generated from .NET type MySqlConnector.Core.IMySqlCommand
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * provides an internal abstraction over  and .
 */
interface IMySqlCommand
{
    /**
     * @property string $CommandText
     * @property \System\Data\CommandType $CommandType
     * @property bool $AllowUserVariables
     * @property \System\Data\CommandBehavior $CommandBehavior
     * @property \MySqlConnector\MySqlParameterCollection $RawParameters
     * @property \MySqlConnector\MySqlConnection $Connection
     * @property int $LastInsertedId
     * @property \MySqlConnector\MySqlParameterCollection $OutParameters
     * @property \MySqlConnector\MySqlParameter $ReturnParameter
     * @property \MySqlConnector\Core\ICancellableCommand $CancellableCommand
     */
    /**
     * @return \MySqlConnector\Core\PreparedStatements
     */
    public function TryGetPreparedStatements();

    /**
     * @param int $lastInsertedId
     * @return void
     */
    public function SetLastInsertedId($lastInsertedId);

}
