<?php
declare(strict_types=1);

namespace Tmds\DBus\Protocol;

/**
 * Stub generated from .NET type Tmds.DBus.Protocol.MethodContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MethodContext
{
    /**
     * @var \Tmds\DBus\Protocol\Message
     */
    public $Request;

    /**
     * @var \Tmds\DBus\Protocol\Connection
     */
    public $Connection;

    /**
     * @var \System\Threading\CancellationToken
     */
    public $RequestAborted;

    /**
     * @var bool
     */
    public $ReplySent;

    /**
     * @var bool
     */
    public $NoReplyExpected;

    /**
     * @var bool
     */
    public $IsDBusIntrospectRequest;

    /**
     * @param string $signature
     * @return \Tmds\DBus\Protocol\MessageWriter
     */
    public function CreateReplyWriter($signature) {}

    /**
     * @param \Tmds\DBus\Protocol\MessageBuffer $message
     * @return void
     */
    public function Reply($message) {}

    /**
     * @param string $errorName
     * @param string $errorMsg
     * @return void
     */
    public function ReplyError($errorName = null, $errorMsg = null) {}

}
