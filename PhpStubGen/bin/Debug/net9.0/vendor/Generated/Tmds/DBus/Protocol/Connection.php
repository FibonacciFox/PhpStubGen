<?php
declare(strict_types=1);

namespace Tmds\DBus\Protocol;

/**
 * Stub generated from .NET type Tmds.DBus.Protocol.Connection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Connection implements \System\IDisposable
{
    /**
     * @var \Tmds\DBus\Protocol\Connection
     */
    public static $System;

    /**
     * @var \Tmds\DBus\Protocol\Connection
     */
    public static $Session;

    /**
     * @var string
     */
    public $UniqueName;

    /**
     * @return \System\Threading\Tasks\ValueTask
     */
    public function ConnectAsync() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \Tmds\DBus\Protocol\MessageBuffer $message
     * @return \System\Threading\Tasks\Task
     */
    public function CallMethodAsync($message) {}

    /**
     * @param \Tmds\DBus\Protocol\IMethodHandler $methodHandler
     * @return void
     */
    public function AddMethodHandler($methodHandler) {}

    /**
     * @param string $path
     * @return void
     */
    public function RemoveMethodHandler($path) {}

    /**
     * @return \Tmds\DBus\Protocol\MessageWriter
     */
    public function GetMessageWriter() {}

    /**
     * @param \Tmds\DBus\Protocol\MessageBuffer $message
     * @return bool
     */
    public function TrySendMessage($message) {}

}
