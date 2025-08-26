<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlNotificationEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the set of arguments passed to the notification event handler.
 */
class SqlNotificationEventArgs extends \System\EventArgs
{
    /**
     * @var \System\Data\SqlClient\SqlNotificationInfo
     * Gets a value that indicates the reason for the notification event, such as a row in the database being modified or a table being truncated.
     */
    public $Info;

    /**
     * @var \System\Data\SqlClient\SqlNotificationSource
     * Gets a value that indicates the source that generated the notification, such as a change to the query data or the database's state.
     */
    public $Source;

    /**
     * @var \System\Data\SqlClient\SqlNotificationType
     * Gets a value that indicates whether this notification is generated because of an actual change, or by the subscription.
     */
    public $Type;

}
