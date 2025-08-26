<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlInfoMessageEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides data for the  event.
 */
class SqlInfoMessageEventArgs extends \System\EventArgs
{
    /**
     * @var \System\Data\SqlClient\SqlErrorCollection
     * Gets the collection of warnings sent from the server.
     */
    public $Errors;

    /**
     * @var string
     * Gets the full text of the error sent from the database.
     */
    public $Message;

    /**
     * @var string
     * Gets the name of the object that generated the error.
     */
    public $Source;

    /**
     * Retrieves a string representation of the  event.
     * @return string A string representing the  event.
     */
    public function ToString() {}

}
