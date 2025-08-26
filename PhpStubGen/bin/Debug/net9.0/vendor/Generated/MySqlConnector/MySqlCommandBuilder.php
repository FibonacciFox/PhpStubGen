<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlCommandBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MySqlCommandBuilder extends \System\Data\Common\DbCommandBuilder
{
    /**
     * @var \MySqlConnector\MySqlDataAdapter
     */
    public $DataAdapter;

    /**
     * @method \System\Threading\Tasks\Task DeriveParametersAsync(\MySqlConnector\MySqlCommand $command, \System\Threading\CancellationToken $cancellationToken)
     */
    /**
     * @param \MySqlConnector\MySqlCommand $command
     * @return void
     */
    public static function DeriveParameters($command) {}

    /**
     * @param \MySqlConnector\MySqlCommand $command
     * @return \System\Threading\Tasks\Task
     */
    public static function DeriveParametersAsync($command) {}

    /**
     * @return \MySqlConnector\MySqlCommand
     */
    public function GetDeleteCommand() {}

    /**
     * @return \MySqlConnector\MySqlCommand
     */
    public function GetInsertCommand() {}

    /**
     * @return \MySqlConnector\MySqlCommand
     */
    public function GetUpdateCommand() {}

    /**
     * @param string $unquotedIdentifier
     * @return string
     */
    public function QuoteIdentifier($unquotedIdentifier) {}

    /**
     * @param string $quotedIdentifier
     * @return string
     */
    public function UnquoteIdentifier($quotedIdentifier) {}

}
