<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Network
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Socket functions.
 */
abstract class Network
{
    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $target
     * @param int $port
     * @return \Pchp\Core\PhpResource
     */
    public static function pfsockopen($ctx, $target, $port) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $target
     * @param int $port
     * @return \Pchp\Core\PhpResource
     */
    public static function fsockopen($ctx, $target, $port) {}

    /**
     * Gets status.
     * @param \Pchp\Core\PhpResource $stream A stream.
     * @return \Pchp\Core\PhpArray The array containing status info.
     */
    public static function socket_get_status($stream) {}

    /**
     * Sets blocking mode.
     * @param \Pchp\Core\PhpResource $stream
     * @param bool $enable
     * @return bool
     */
    public static function socket_set_blocking($stream, $enable) {}

    /**
     * Sets a timeout.
     * @param \Pchp\Core\PhpResource $stream A stream.
     * @param int $seconds Seconds part of the timeout.
     * @param int $microseconds Microseconds part of the timeout.
     * @return bool
     */
    public static function socket_set_timeout($stream, $seconds, $microseconds = null) {}

    /**
     * Get protocol number associated with protocol name.
     * @param string $name
     * @return int
     */
    public static function getprotobyname($name) {}

    /**
     * Get protocol number associated with protocol name.
     * @param \System\Net\Sockets\ProtocolType $type
     * @return string
     */
    public static function getprotobynumber($type) {}

}
