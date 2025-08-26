<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlDataAdapter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MySqlDataAdapter extends \System\Data\Common\DbDataAdapter
{
    /**
     * @var \MySqlConnector\MySqlCommand
     */
    public $DeleteCommand;

    /**
     * @var \MySqlConnector\MySqlCommand
     */
    public $InsertCommand;

    /**
     * @var \MySqlConnector\MySqlCommand
     */
    public $SelectCommand;

    /**
     * @var \MySqlConnector\MySqlCommand
     */
    public $UpdateCommand;

    /**
     * @var int
     */
    public $UpdateBatchSize;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->RowUpdating->add(callable $callback);
     */
    public $RowUpdating;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->RowUpdated->add(callable $callback);
     */
    public $RowUpdated;

}
