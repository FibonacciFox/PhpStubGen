<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.StreamSocket
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Gives access to various network-based stream properties.
 */
abstract class StreamSocket
{
    /**
     * @method \Pchp\Core\PhpValue stream_socket_enable_crypto(\Pchp\Core\PhpResource $stream, bool $enable, \Pchp\Library\Streams\StreamSocket\CryptoMethod $crypto_method, \Pchp\Core\PhpResource $session_stream)
     */
    /**
     * Retrieve list of registered socket transports
     * @return \Pchp\Core\PhpArray
     */
    public static function stream_get_transports() {}

    /**
     * Retrieve the name of the local or remote sockets.
     * @param \Pchp\Core\PhpResource $handle
     * @param bool $wantPeer
     * @return string
     */
    public static function stream_socket_get_name($handle, $wantPeer) {}

    /**
     * Open client socket.
     * @param \Pchp\Core\Context $ctx
     * @param string $remoteSocket
     * @return \Pchp\Core\PhpResource
     */
    public static function stream_socket_client($ctx, $remoteSocket) {}

    /**
     * Open client socket.
     * @param \Pchp\Core\Context $ctx
     * @param string $localSocket
     * @return \Pchp\Core\PhpResource
     */
    public static function stream_socket_server($ctx, $localSocket) {}

    /**
     * @param \Pchp\Core\PhpResource $socket
     * @param int $length
     * @param \Pchp\Library\Streams\StreamSocket\SendReceiveOptions $flags
     * @return string
     */
    public static function stream_socket_recvfrom($socket, $length, $flags = null) {}

    /**
     * @param \Pchp\Core\PhpResource $socket
     * @param string $data
     * @param \Pchp\Library\Streams\StreamSocket\SendReceiveOptions $flags
     * @param string $address
     * @return int
     */
    public static function stream_socket_sendto($socket, $data, $flags = null, $address = null) {}

    /**
     * Shutdown a full-duplex connection.
     * @param \Pchp\Core\PhpResource $stream
     * @param \System\Net\Sockets\SocketShutdown $how One of the following constants: - STREAM_SHUT_RD (disable further receptions) - STREAM_SHUT_WR (disable further transmissions) - STREAM_SHUT_RDWR (disable further receptions and transmissions).
     * @return bool
     */
    public static function stream_socket_shutdown($stream, $how) {}

    /**
     * Turns encryption on/off on an already connected socket
     * @param \Pchp\Core\PhpResource $stream The stream resource.
     * @param bool $enable Enable/disable cryptography on the stream.
     * @return \Pchp\Core\PhpValue Returns TRUE on success, FALSE if negotiation has failed or 0 if there isn't enough data and you should try again (only for non-blocking sockets).
     */
    public static function stream_socket_enable_crypto($stream, $enable) {}

}
