<?php
declare(strict_types=1);

namespace System\Data\Sql;

/**
 * Stub generated from .NET type System.Data.Sql.SqlNotificationRequest
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a request for notification for a given command.
 */
class SqlNotificationRequest
{
    /**
     * @var string
     * Gets or sets the SQL Server Service Broker service name where notification messages are posted.
     */
    public $Options;

    /**
     * @var int
     * Gets or sets a value that specifies how long SQL Server waits for a change to occur before the operation times out.
     */
    public $Timeout;

    /**
     * @var string
     * Gets or sets an application-specific identifier for this notification.
     */
    public $UserData;

}
