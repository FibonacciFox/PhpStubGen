<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpDataStream
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for data stream connections
 */
class FtpDataStream extends \FluentFTP\FtpSocketStream
{
    /**
     * @var \FluentFTP\FtpReply
     * Gets the status of the command that was used to open this data channel
     */
    public $CommandStatus;

    /**
     * @var \FluentFTP\FtpClient
     * Gets or sets the control connection for this data stream. Setting the control connection causes the object to be cloned and a new connection is made to the server to carry out the task. This ensures that multiple streams can be opened simultaneously.
     */
    public $ControlConnection;

    /**
     * @var int
     * Gets or sets the length of the stream. Only valid for file transfers and only valid on servers that support the Size command.
     */
    public $Length;

    /**
     * @var int
     * Gets or sets the position of the stream
     */
    public $Position;

    /**
     * Reads data off the stream
     * @param array $buffer The buffer to read into
     * @param int $offset Where to start in the buffer
     * @param int $count Number of bytes to read
     * @return int The number of bytes read
     */
    public function Read($buffer, $offset, $count) {}

    /**
     * Writes data to the stream
     * @param array $buffer The buffer to write to the stream
     * @param int $offset Where to start in the buffer
     * @param int $count The number of bytes to write to the buffer
     * @return void
     */
    public function Write($buffer, $offset, $count) {}

    /**
     * Writes data to the stream asynchronously
     * @param array $buffer The buffer to write to the stream
     * @param int $offset Where to start in the buffer
     * @param int $count The number of bytes to write to the buffer
     * @param \System\Threading\CancellationToken $token The  for this task
     * @return \System\Threading\Tasks\Task
     */
    public function WriteAsync($buffer, $offset, $count, $token) {}

    /**
     * Sets the length of this stream
     * @param int $value Value to apply to the Length property
     * @return void
     */
    public function SetLength($value) {}

    /**
     * Sets the position of the stream. Intended to be used internally by FtpControlConnection.
     * @param int $pos The position
     * @return void
     */
    public function SetPosition($pos) {}

    /**
     * Closes the connection and reads the server's reply
     * @return \FluentFTP\FtpReply
     */
    public function Close() {}

}
