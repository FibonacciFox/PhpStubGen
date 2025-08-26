<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * is thrown when MySQL Server returns an error code, or there is a communication error with the server.
 */
class MySqlException extends \System\Data\Common\DbException
{
    /**
     * @var int
     * A  value identifying the kind of error. Prefer to use the  property.
     */
    public $Number;

    /**
     * @var \MySqlConnector\MySqlErrorCode
     * A  value identifying the kind of error.
     */
    public $ErrorCode;

    /**
     * @var string
     * A SQLSTATE code identifying the kind of error.
     */
    public $SqlState;

    /**
     * @var bool
     * Returns true if this exception could indicate a transient error condition (that could succeed if retried); otherwise, false.
     */
    public $IsTransient;

    /**
     * @var \System\Collections\IDictionary
     * Gets a collection of key/value pairs that provide additional information about the exception.
     */
    public $Data;

    /**
     * Sets the  with information about the exception.
     * @param \System\Runtime\Serialization\SerializationInfo $info The  that will be set.
     * @param \System\Runtime\Serialization\StreamingContext $context The context.
     * @return void
     */
    public function GetObjectData($info, $context) {}

}
