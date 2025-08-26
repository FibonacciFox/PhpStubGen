<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlDependency
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  object represents a query notification dependency between an application and an instance of SQL Server. An application can create a  object and register to receive notifications via the  event handler.
 */
class SqlDependency
{
    /**
     * @var bool
     * Gets a value that indicates whether one of the result sets associated with the dependency has changed.
     */
    public $HasChanges;

    /**
     * @var string
     * Gets a value that uniquely identifies this instance of the  class.
     */
    public $Id;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a notification is received for any of the commands associated with this  object.
     * Use: $hook = $this->OnChange->add(callable $callback);
     */
    public $OnChange;

    /**
     * @method bool Start(string $connectionString, string $queue)
     * @method bool Stop(string $connectionString, string $queue)
     */
    /**
     * Associates a  object with this  instance.
     * @param \System\Data\SqlClient\SqlCommand $command A  object containing a statement that is valid for notifications.
     * @return void
     */
    public function AddCommandDependency($command) {}

    /**
     * Starts the listener for receiving dependency change notifications from the instance of SQL Server specified by the connection string.
     * @param string $connectionString The connection string for the instance of SQL Server from which to obtain change notifications.
     * @return bool if the listener initialized successfully;  if a compatible listener already exists.
     */
    public static function Start($connectionString) {}

    /**
     * Stops a listener for a connection specified in a previous  call.
     * @param string $connectionString Connection string for the instance of SQL Server that was used in a previous  call.
     * @return bool if the listener was completely stopped;  if the  was unbound from the listener, but there are is at least one other  using the same listener.
     */
    public static function Stop($connectionString) {}

}
