<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.SocketStream
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An implementation of  as an encapsulation of System.Net.Socket transports.
 */
class SocketStream extends \Pchp\Library\Streams\PhpStream
{
    /**
     * @var bool
     */
    public $CanReadWithoutLock;

    /**
     * @var bool
     */
    public $CanWriteWithoutLock;

    /**
     * @var \System\Net\Sockets\Socket
     * The encapsulated network socket.
     */
    public $Socket;

    /**
     * @var \System\Net\Security\SslStream
     * Optionally, SSL stream wrapping the socket if encryption is enabled.
     */
    public $SslStream;

    /**
     * @var \System\IO\Stream
     */
    public $RawStream;

    /**
     * @param \Pchp\Library\Streams\StreamParameterOptions $option
     * @param \Pchp\Core\PhpValue $value
     * @return bool
     */
    public function SetParameter($option, $value) {}

    /**
     * @param \Pchp\Core\PhpResource $handle
     * @return \Pchp\Library\Streams\SocketStream
     */
    public static function GetValid($handle) {}

}
