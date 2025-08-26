<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.PhpStreams
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PhpStreams
{
    /**
     * @method bool stream_is_local(\Pchp\Core\Context $ctx, string $url)
     * @method bool sapi_windows_vt100_support(\Pchp\Core\PhpResource $stream, bool $enable)
     */
    /**
     * Copies data from one stream to another.
     * @param \Pchp\Core\PhpResource $source Stream to copy data from. Opened for reading.
     * @param \Pchp\Core\PhpResource $destination Stream to copy data to. Opened for writing.
     * @param int $maxlength The maximum count of bytes to copy (-1 to copy entire  stream.
     * @param int $offset The offset where to start to copy data.
     * @return int
     */
    public static function stream_copy_to_stream($source, $destination, $maxlength = null, $offset = null) {}

    /**
     * Gets line from stream resource up to a given delimiter
     * @param \Pchp\Core\PhpResource $handle A handle to a stream opened for reading.
     * @param int $length Maximum length of the return value.
     * @param string $ending A string containing the end-of-line delimiter.
     * @return string One line from the stream without the  string at the end.
     */
    public static function stream_get_line($handle, $length, $ending) {}

    /**
     * Retrieves header/meta data from streams/file pointers
     * @param \Pchp\Core\PhpResource $resource
     * @return \Pchp\Core\PhpArray
     */
    public static function stream_get_meta_data($resource) {}

    /**
     * Reads entire content of the stream.
     * @param \Pchp\Core\PhpResource $handle
     * @param int $maxLength
     * @param int $offset
     * @return \Pchp\Core\PhpString
     */
    public static function stream_get_contents($handle, $maxLength = null, $offset = null) {}

    /**
     * Set blocking/non-blocking (synchronous/asynchronous I/O operations) mode on a stream.
     * @param \Pchp\Core\PhpResource $resource A handle to a stream resource.
     * @param bool $enable If enable is false, the given stream will be switched to non-blocking mode, and if true, it will be switched to blocking mode. This affects calls like fgets() and fread() that read from the stream. In non-blocking mode an fgets() call will always return right away while in blocking mode it will wait for data to become available on the stream.
     * @return bool true if the operation is supported and was successful, false otherwise.
     */
    public static function stream_set_blocking($resource, $enable) {}

    /**
     * Set timeout period on a stream
     * @param \Pchp\Core\PhpResource $resource A handle to a stream opened for reading.
     * @param int $seconds The number of seconds.
     * @param int $microseconds The number of microseconds.
     * @return bool true if the operation is supported and was successful, false otherwise.
     */
    public static function stream_set_timeout($resource, $seconds, $microseconds = null) {}

    /**
     * Sets file buffering on the given stream.
     * @param \Pchp\Core\PhpResource $resource The stream to set write buffer size to.
     * @param int $buffer Number of bytes the output buffer holds before passing to the underlying stream.
     * @return bool true on success.
     */
    public static function set_file_buffer($resource, $buffer) {}

    /**
     * Sets file buffering on the given stream.
     * @param \Pchp\Core\PhpResource $resource The stream to set write buffer size to.
     * @param int $buffer Number of bytes the output buffer holds before passing to the underlying stream.
     * @return bool true on success.
     */
    public static function stream_set_write_buffer($resource, $buffer) {}

    /**
     * Resolve filename against the include path
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $filename The filename to resolve.
     * @return string Returns a string containing the resolved absolute filename, or FALSE on failure.
     */
    public static function stream_resolve_include_path($ctx, $filename) {}

    /**
     * Checks if a stream, or a URL, is a local one or not.
     * @param \Pchp\Library\Streams\PhpStream $stream The stream resource to check.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function stream_is_local($stream) {}

    /**
     * Determines if  refers to a valid terminal type device.
     * @param \Pchp\Core\PhpResource $stream Stream resource. If null or not a stream resource, warning is thrown and function returns false.
     * @return bool
     */
    public static function stream_isatty($stream) {}

    /**
     * @param \Pchp\Core\PhpResource $stream
     * @return bool
     */
    public static function sapi_windows_vt100_support($stream) {}

}
