<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlBatchCommand
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MySqlBatchCommand extends \System\Data\Common\DbBatchCommand implements \MySqlConnector\Core\IMySqlCommand
{
    /**
     * @var string
     */
    public $CommandText;

    /**
     * @var \System\Data\CommandType
     */
    public $CommandType;

    /**
     * @var int
     */
    public $RecordsAffected;

    /**
     * @var \MySqlConnector\MySqlParameterCollection
     */
    public $Parameters;

    /**
     * @return string
     */
    public function get_CommandText() {}

    /**
     * @return \System\Data\CommandType
     */
    public function get_CommandType() {}

    /**
     * @return bool
     */
    public function get_AllowUserVariables() {}

    /**
     * @return \System\Data\CommandBehavior
     */
    public function get_CommandBehavior() {}

    /**
     * @return \MySqlConnector\MySqlParameterCollection
     */
    public function get_RawParameters() {}

    /**
     * @return \MySqlConnector\Core\PreparedStatements
     */
    public function TryGetPreparedStatements() {}

    /**
     * @return \MySqlConnector\MySqlConnection
     */
    public function get_Connection() {}

    /**
     * @return int
     */
    public function get_LastInsertedId() {}

    /**
     * @param int $lastInsertedId
     * @return void
     */
    public function SetLastInsertedId($lastInsertedId) {}

    /**
     * @return \MySqlConnector\MySqlParameterCollection
     */
    public function get_OutParameters() {}

    /**
     * @param \MySqlConnector\MySqlParameterCollection $value
     * @return void
     */
    public function set_OutParameters($value) {}

    /**
     * @return \MySqlConnector\MySqlParameter
     */
    public function get_ReturnParameter() {}

    /**
     * @param \MySqlConnector\MySqlParameter $value
     * @return void
     */
    public function set_ReturnParameter($value) {}

    /**
     * @return \MySqlConnector\Core\ICancellableCommand
     */
    public function get_CancellableCommand() {}

}
