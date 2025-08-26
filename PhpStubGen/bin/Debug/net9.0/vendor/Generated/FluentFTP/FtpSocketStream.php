<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpSocketStream
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Stream class used for talking. Used by FtpClient, extended by FtpDataStream
 */
class FtpSocketStream extends \System\IO\Stream
{
    /**
     * @var int
     * Gets or sets the length of time in milliseconds that must pass since the last socket activity before calling Poll() on the socket to test for connectivity. Setting this interval too low will have a negative impact on performance. Setting this interval to 0 disables Poll()'ing all together. The default value is 15 seconds.
     */
    public $SocketPollInterval;

    /**
     * @var bool
     * Gets a value indicating if this socket stream is connected
     */
    public $IsConnected;

    /**
     * @var bool
     * Gets a value indicating if encryption is being used
     */
    public $IsEncrypted;

    /**
     * @var \System\Security\Authentication\SslProtocols
     * The negotiated SSL/TLS protocol version. Will have a valid value after connection is complete.
     */
    public $SslProtocolActive;

    /**
     * @var bool
     * Gets a value indicating if this stream can be read
     */
    public $CanRead;

    /**
     * @var bool
     * Gets a value indicating if this stream if seekable
     */
    public $CanSeek;

    /**
     * @var bool
     * Gets a value indicating if this stream can be written to
     */
    public $CanWrite;

    /**
     * @var int
     * Gets the length of the stream
     */
    public $Length;

    /**
     * @var int
     * Gets the current position of the stream. Trying to set this property throws an InvalidOperationException()
     */
    public $Position;

    /**
     * @var int
     * Gets or sets the amount of time to wait for a read operation to complete. Default value is Timeout.Infinite.
     */
    public $ReadTimeout;

    /**
     * @var int
     * Gets or sets the length of time milliseconds to wait for a connection succeed before giving up. The default is 30000 (30 seconds).
     */
    public $ConnectTimeout;

    /**
     * @var \System\Net\IPEndPoint
     * Gets the local end point of the socket
     */
    public $LocalEndPoint;

    /**
     * @var \System\Net\IPEndPoint
     * Gets the remote end point of the socket
     */
    public $RemoteEndPoint;

    /**
     * @var \Pchp\Core\ClrEvent
     * Event is fired when a SSL certificate needs to be validated
     * Use: $hook = $this->ValidateCertificate->add(callable $callback);
     */
    public $ValidateCertificate;

    /**
     * @method void ActivateEncryption(string $targethost, \System\Security\Cryptography\X509Certificates\X509CertificateCollection $clientCerts)
     * @method void ActivateEncryption(string $targethost, \System\Security\Cryptography\X509Certificates\X509CertificateCollection $clientCerts, \System\Security\Authentication\SslProtocols $sslProtocols)
     * @method \System\Threading\Tasks\Task ActivateEncryptionAsync(string $targethost, \System\Security\Cryptography\X509Certificates\X509CertificateCollection $clientCerts)
     * @method \System\Threading\Tasks\Task ActivateEncryptionAsync(string $targethost, \System\Security\Cryptography\X509Certificates\X509CertificateCollection $clientCerts, \System\Security\Authentication\SslProtocols $sslProtocols)
     */
    /**
     * Throws an InvalidOperationException
     * @param int $offset Ignored
     * @param \System\IO\SeekOrigin $origin Ignored
     * @return int
     */
    public function Seek($offset, $origin) {}

    /**
     * Throws an InvalidOperationException
     * @param int $value Ignored
     * @return void
     */
    public function SetLength($value) {}

    /**
     * Flushes the stream
     * @return void
     */
    public function Flush() {}

    /**
     * Flushes the stream asynchronously
     * @param \System\Threading\CancellationToken $token The  for this task
     * @return \System\Threading\Tasks\Task
     */
    public function FlushAsync($token) {}

    /**
     * Reads data from the stream
     * @param array $buffer Buffer to read into
     * @param int $offset Where in the buffer to start
     * @param int $count Number of bytes to be read
     * @return int The amount of bytes read from the stream
     */
    public function Read($buffer, $offset, $count) {}

    /**
     * Reads a line from the socket
     * @param \System\Text\Encoding $encoding The type of encoding used to convert from byte[] to string
     * @return string A line from the stream, null if there is nothing to read
     */
    public function ReadLine($encoding) {}

    /**
     * Writes data to the stream
     * @param array $buffer Buffer to write to stream
     * @param int $offset Where in the buffer to start
     * @param int $count Number of bytes to be read
     * @return void
     */
    public function Write($buffer, $offset, $count) {}

    /**
     * Writes data to the stream asynchronously
     * @param array $buffer Buffer to write to stream
     * @param int $offset Where in the buffer to start
     * @param int $count Number of bytes to be read
     * @param \System\Threading\CancellationToken $token The  for this task
     * @return \System\Threading\Tasks\Task
     */
    public function WriteAsync($buffer, $offset, $count, $token) {}

    /**
     * Writes a line to the stream using the specified encoding
     * @param \System\Text\Encoding $encoding Encoding used for writing the line
     * @param string $buf The data to write
     * @return void
     */
    public function WriteLine($encoding, $buf) {}

    /**
     * Writes a line to the stream using the specified encoding asynchronously
     * @param \System\Text\Encoding $encoding Encoding used for writing the line
     * @param string $buf The data to write
     * @param \System\Threading\CancellationToken $token The  for this task
     * @return \System\Threading\Tasks\Task
     */
    public function WriteLineAsync($encoding, $buf, $token) {}

    /**
     * Disconnects from server
     * @return void
     */
    public function Close() {}

    /**
     * Sets socket options on the underlying socket
     * @param \System\Net\Sockets\SocketOptionLevel $level SocketOptionLevel
     * @param \System\Net\Sockets\SocketOptionName $name SocketOptionName
     * @param bool $value SocketOptionValue
     * @return void
     */
    public function SetSocketOption($level, $name, $value) {}

    /**
     * Connect to the specified host
     * @param string $host The host to connect to
     * @param int $port The port to connect to
     * @param \FluentFTP\FtpIpVersion $ipVersions Internet Protocol versions to support during the connection phase
     * @return void
     */
    public function Connect($host, $port, $ipVersions) {}

    /**
     * Connect to the specified host
     * @param string $host The host to connect to
     * @param int $port The port to connect to
     * @param \FluentFTP\FtpIpVersion $ipVersions Internet Protocol versions to support during the connection phase
     * @param \System\Threading\CancellationToken $token The token that can be used to cancel the entire process
     * @return \System\Threading\Tasks\Task
     */
    public function ConnectAsync($host, $port, $ipVersions, $token) {}

    /**
     * Activates SSL on this stream using default protocols. Fires the ValidateCertificate event. If this event is not handled and there are SslPolicyErrors present, the certificate will not be accepted.
     * @param string $targethost The host to authenticate the certificate against
     * @return void
     */
    public function ActivateEncryption($targethost) {}

    /**
     * Activates SSL on this stream using default protocols. Fires the ValidateCertificate event. If this event is not handled and there are SslPolicyErrors present, the certificate will not be accepted.
     * @param string $targethost The host to authenticate the certificate against
     * @return \System\Threading\Tasks\Task
     */
    public function ActivateEncryptionAsync($targethost) {}

    /**
     * Instructs this stream to listen for connections on the specified address and port
     * @param \System\Net\IPAddress $address The address to listen on
     * @param int $port The port to listen on
     * @return void
     */
    public function Listen($address, $port) {}

    /**
     * Accepts a connection from a listening socket
     * @return void
     */
    public function Accept() {}

    /**
     * Accepts a connection from a listening socket
     * @return \System\Threading\Tasks\Task
     */
    public function AcceptAsync() {}

}
