<?php
declare(strict_types=1);

namespace Peachpie\Library\Network;

/**
 * Stub generated from .NET type Peachpie.Library.Network.Sockets
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * "socket" extension functions.
 */
abstract class Sockets
{
    /**
     * @method int socket_write(\Pchp\Core\PhpResource $socket, array $buffer, int $length)
     */
    /**
     * Accepts a connection on a socket.
     * @param \Pchp\Core\PhpResource $socket
     * @return \Pchp\Core\PhpResource Returns a new socket resource on success, or FALSE on error.
     */
    public static function socket_accept($socket) {}

    /**
     * Get information about addrinfo.
     * @param \Pchp\Core\PhpResource $resource
     * @return \Pchp\Core\PhpArray
     */
    public static function socket_addrinfo_explain($resource) {}

    /**
     * Binds a name to a socket.
     * @param \Pchp\Core\PhpResource $socket
     * @param string $address
     * @param int $port The port parameter is only used when binding an  socket, and designates the port on which to listen for connections.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function socket_bind($socket, $address, $port = null) {}

    /**
     * Clears the error on the socket or the last error code.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpResource $socket
     * @return void
     */
    public static function socket_clear_error($ctx, $socket = null) {}

    /**
     * Closes a socket resource.
     * @param \Pchp\Core\PhpResource $socket
     * @return void
     */
    public static function socket_close($socket) {}

    /**
     * Initiates a connection on a socket.
     * @param \Pchp\Core\PhpResource $socket
     * @param string $address
     * @param int $port
     * @return bool
     */
    public static function socket_connect($socket, $address, $port = null) {}

    /**
     * Opens a socket on port to accept connections.
     * @param int $port
     * @param int $backlog
     * @return \Pchp\Core\PhpResource
     */
    public static function socket_create_listen($port, $backlog = null) {}

    /**
     * Create a socket(endpoint for communication).
     * @param \System\Net\Sockets\AddressFamily $domain
     * @param \System\Net\Sockets\SocketType $type
     * @param \System\Net\Sockets\ProtocolType $protocol
     * @return \Pchp\Core\PhpResource
     */
    public static function socket_create($domain, $type, $protocol) {}

    /**
     * Export a socket extension resource into a stream that encapsulates a socket.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpResource $socket
     * @return \Pchp\Library\Streams\SocketStream
     */
    public static function socket_export_stream($ctx, $socket) {}

    /**
     * Gets socket options for the socket
     * @param \Pchp\Core\PhpResource $socket
     * @param \System\Net\Sockets\SocketOptionLevel $level
     * @param \System\Net\Sockets\SocketOptionName $option
     * @return \Pchp\Core\PhpValue
     */
    public static function socket_get_option($socket, $level, $option) {}

    /**
     * Alias of socket_get_option.
     * @param \Pchp\Core\PhpResource $socket
     * @param \System\Net\Sockets\SocketOptionLevel $level
     * @param \System\Net\Sockets\SocketOptionName $option
     * @return \Pchp\Core\PhpValue
     */
    public static function socket_getopt($socket, $level, $option) {}

    /**
     * Imports a stream that encapsulates a socket into a socket extension resource.
     * @param \Pchp\Core\PhpResource $stream
     * @return \Pchp\Core\PhpResource
     */
    public static function socket_import_stream($stream) {}

    /**
     * Returns the last error on the socket.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpResource $socket
     * @return int
     */
    public static function socket_last_error($ctx, $socket = null) {}

    /**
     * Listens for a connection on a socket.
     * @param \Pchp\Core\PhpResource $socket
     * @param int $backlog
     * @return bool
     */
    public static function socket_listen($socket, $backlog = null) {}

    /**
     * Reads a maximum of length bytes from a socket.
     * @param \Pchp\Core\PhpResource $socket
     * @param int $length
     * @param int $type Either  or .
     * @return \Pchp\Core\PhpString
     */
    public static function socket_read($socket, $length, $type = null) {}

    /**
     * Receives data from a connected socket.
     * @param \Pchp\Core\PhpResource $socket
     * @param \Pchp\Core\PhpAlias $buf
     * @param int $length
     * @param \System\Net\Sockets\SocketFlags $flags
     * @return int
     */
    public static function socket_recv($socket, $buf, $length, $flags) {}

    /**
     * Sends data to a connected socket.
     * @param \Pchp\Core\PhpResource $socket Socket resource.
     * @param array $buffer Buffer containing the data.
     * @param int $length Number of bytes that will be sent from .
     * @param \System\Net\Sockets\SocketFlags $flags Optional socket flags.
     * @return int Number of bytes sent, or FALSE on error.
     */
    public static function socket_send($socket, $buffer, $length, $flags) {}

    /**
     * Sends a message to a socket, whether it is connected or not.
     * @param \Pchp\Core\PhpResource $socket
     * @param array $buffer
     * @param int $length
     * @param \System\Net\Sockets\SocketFlags $flags
     * @param string $addr
     * @param int $port
     * @return int
     */
    public static function socket_sendto($socket, $buffer, $length, $flags, $addr, $port = null) {}

    /**
     * Sets blocking mode.
     * @param \Pchp\Core\PhpResource $socket
     * @return bool
     */
    public static function socket_set_block($socket) {}

    /**
     * Sets nonblocking mode.
     * @param \Pchp\Core\PhpResource $socket
     * @return bool
     */
    public static function socket_set_nonblock($socket) {}

    /**
     * Sets socket options for the socket.
     * @param \Pchp\Core\PhpResource $socket
     * @param \System\Net\Sockets\SocketOptionLevel $level
     * @param \System\Net\Sockets\SocketOptionName $option
     * @param \Pchp\Core\PhpValue $option_value
     * @return bool
     */
    public static function socket_set_option($socket, $level, $option, $option_value) {}

    /**
     * Alias of .
     * @param \Pchp\Core\PhpResource $socket
     * @param \System\Net\Sockets\SocketOptionLevel $level
     * @param \System\Net\Sockets\SocketOptionName $option
     * @param \Pchp\Core\PhpValue $option_value
     * @return bool
     */
    public static function socket_setopt($socket, $level, $option, $option_value) {}

    /**
     * Shuts down a socket for receiving, sending, or both.
     * @param \Pchp\Core\PhpResource $socket
     * @param \System\Net\Sockets\SocketShutdown $how 0 Shutdown socket reading 1 Shutdown socket writing 2 Shutdown socket reading and writing
     * @return bool
     */
    public static function socket_shutdown($socket, $how = null) {}

    /**
     * Return a string describing a socket error.
     * @param \System\Net\Sockets\SocketError $errno
     * @return string
     */
    public static function socket_strerror($errno) {}

    /**
     * Write to a socket.
     * @param \Pchp\Core\PhpResource $socket
     * @param array $buffer
     * @return int
     */
    public static function socket_write($socket, $buffer) {}

}
