<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.PhpStream
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Abstraction of streaming behavior for PHP. PhpStreams are opened by StreamWrappers on a call to fopen().
 */
abstract class PhpStream extends \Pchp\Core\PhpResource
{
    /**
     * @var bool
     */
    public $CanSeek;

    /**
     * @var bool
     */
    public $Eof;

    /**
     * @var bool
     */
    public $CanReadWithoutLock;

    /**
     * @var bool
     */
    public $CanWriteWithoutLock;

    /**
     * @var \System\IO\Stream
     */
    public $RawStream;

    /**
     * @var \Pchp\Library\Streams\StreamContext
     * The stream context options resource.
     */
    public $Context;

    /**
     * @var bool
     * Gets the Auto-remove option of this stream.
     */
    public $IsTemporary;

    /**
     * @var bool
     * Gets or sets the read fragmentation behavior.
     */
    public $IsReadBuffered;

    /**
     * @var bool
     * Gets the write fragmentation behavior.
     */
    public $IsWriteBuffered;

    /**
     * @var int
     * Gets the writing pointer position in the buffered stream.
     */
    public $WritePosition;

    /**
     * @var int
     * Gets the reading pointer position in the buffered stream.
     */
    public $ReadPosition;

    /**
     * @var \System\Object
     * PHP wrapper specific data. See wrapper_data array item. Can be null.
     */
    public $WrapperSpecificData;

    /**
     * @var bool
     * true if the stream was opened for writing.
     */
    public $CanWrite;

    /**
     * @var bool
     * true if the stream was opened for reading.
     */
    public $CanRead;

    /**
     * @var bool
     * true if the stream was opened in the text access-mode.
     */
    public $IsText;

    /**
     * @var bool
     * true if the stream was opened in the binary access-mode.
     */
    public $IsBinary;

    /**
     * @var bool
     * true if the stream persists accross multiple scripts.
     */
    public $IsPersistent;

    /**
     * @var int
     * For fgetss() to handle multiline tags.
     */
    public $StripTagsState;

    /**
     * @method \Pchp\Library\Streams\PhpStream Open(\Pchp\Core\Context $ctx, string $path, string $mode)
     * @method \Pchp\Library\Streams\PhpStream Open(\Pchp\Core\Context $ctx, string $path, string $mode, \Pchp\Library\Streams\StreamOpenOptions $options)
     * @method \Pchp\Library\Streams\PhpStream Open(\Pchp\Core\Context $ctx, string $path, string $mode, \Pchp\Library\Streams\StreamOpenOptions $options, \Pchp\Library\Streams\StreamContext $context)
     * @method \Pchp\Library\Streams\TextElement ReadContents(int $maxLength)
     * @method \Pchp\Library\Streams\TextElement ReadContents(int $maxLength, int $offset)
     * @method \Pchp\Library\Streams\PhpStream GetValid(\Pchp\Core\PhpResource $handle, \System\IO\FileAccess $desiredAccess)
     */
    /**
     * Simple version of the stream opening function
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $path URI or filename of the resource to be opened
     * @param \Pchp\Library\Streams\StreamOpenMode $mode File access mode
     * @return \Pchp\Library\Streams\PhpStream The stream or null in case of error.
     */
    public static function Open($ctx, $path, $mode) {}

    /**
     * Performs all checks on a path passed to a PHP function.
     * @param string $filename A resolved path. Must be an absolute path to a local file.
     * @param \Pchp\Library\Streams\CheckAccessMode $mode One of the .
     * @param \Pchp\Library\Streams\CheckAccessOptions $options true to suppress error messages.
     * @return bool true if the function may continue with file access, falseto fail.
     */
    public static function CheckAccess($filename, $mode, $options) {}

    /**
     * @param \Pchp\Library\Streams\StreamParameterOptions $option
     * @param \Pchp\Core\PhpValue $value
     * @return bool
     */
    public function SetParameter($option, $value) {}

    /**
     * Reads a block of data from the stream up to characters or up to EOLN if  is negative.
     * @param int $length The number of bytes to return, when set to -1 reading carries on up to EOLN or EOF.
     * @param bool $ending If true, the buffers are first searched for \n.
     * @return \Pchp\Library\Streams\TextElement A  or [] containing the data as returned from the last stream filter or null in case of an error or EOF.
     */
    public function ReadData($length, $ending) {}

    /**
     * Reads binary data from the stream. First looks for data into the . When  is not satisfied, new data from the underlying stream are processed.
     * @param int $length The number of bytes to return.
     * @return array containing the binary data read from the stream.
     */
    public function ReadBytes($length) {}

    /**
     * Reads text data from the stream. First looks for data into the . When  is not satisfied, new data from the underlying stream are processed.
     * @param int $length The number of characters to return.
     * @return string containing the text data read from the stream.
     */
    public function ReadString($length) {}

    /**
     * Gets the number of bytes or characters in the first read-buffer or next chunk size.
     * @return int The number of bytes or characters the next call to ReadMaximumData would return.
     */
    public function GetNextDataLength() {}

    /**
     * Most effecient access to the buffered stream consuming one whole buffer at a time. Performs no unnecessary conversions (although attached stream filters may do so).
     * @return \Pchp\Library\Streams\TextElement A  or  containing data read from the stream.
     */
    public function ReadMaximumData() {}

    /**
     * Effecient access to the buffered and filtered stream consuming one whole buffer at a time.
     * @return array A [] containing data read from the stream.
     */
    public function ReadMaximumBytes() {}

    /**
     * Effecient access to the buffered and filtered stream consuming one whole buffer at a time.
     * @return string A  containing data read from the stream.
     */
    public function ReadMaximumString() {}

    /**
     * @return \Pchp\Library\Streams\TextElement
     */
    public function ReadContents() {}

    /**
     * @param int $maxLength
     * @return string
     */
    public function ReadStringContents($maxLength) {}

    /**
     * @param int $maxLength
     * @return array
     */
    public function ReadBinaryContents($maxLength) {}

    /**
     * Reads one line (text ending with the  delimiter) from the stream up to  characters long.
     * @param int $length Maximum length of the returned  or -1 for unlimited result.
     * @param string $ending Delimiter of the returned line or null to use the system default.
     * @return string A  containing one line from the input stream.
     */
    public function ReadLine($length, $ending) {}

    /**
     * Adds a filter to one of the read or write filter chains.
     * @param \Pchp\Library\Streams\IFilter $filter The filter.
     * @param \Pchp\Library\Streams\FilterChainOptions $where The position in the chain.
     * @return void
     */
    public function AddFilter($filter, $where) {}

    /**
     * Removes a filter from the filter chains.
     * @param \Pchp\Library\Streams\IFilter $filter
     * @param \Pchp\Library\Streams\FilterChainOptions $where
     * @return bool
     */
    public function RemoveFilter($filter, $where) {}

    /**
     * Write all the output buffer to the underlying stream and flush it.
     * @return bool true on success, false on error.
     */
    public function Flush() {}

    /**
     * Apppends the binary data to the output buffer passing through the output filter-chain. When the buffer is full or buffering is disabled, pass the data to the low-level stream.
     * @param array $data The  to store.
     * @return int Number of bytes successfully written or -1 on an error.
     */
    public function WriteBytes($data) {}

    /**
     * Apppends the text data to the output buffer passing through the output filter-chain. When the buffer is full or buffering is disabled, pass the data to the low-level stream.
     * @param string $data The  to store.
     * @return int Number of characters successfully written or -1 on an error.
     */
    public function WriteString($data) {}

    /**
     * Passes the data through output filter-chain to the output buffer. When the buffer is full or buffering is disabled, passes the data to the low-level stream.
     * @param \Pchp\Library\Streams\TextElement $data The data to store (filters will handle the type themselves).
     * @param bool $closing true when this method is called from close() to prune all the pending filters with closing set to true.
     * @return int Number of character entities successfully written or -1 on an error.
     */
    public function WriteData($data, $closing = null) {}

    /**
     * Sets the read/write pointer in the stream to a new position.
     * @param int $offset The offset from the position denoted by .
     * @param \System\IO\SeekOrigin $whence One of the  flags.
     * @return bool true if the operation was successful.
     */
    public function Seek($offset, $whence) {}

    /**
     * Gets the current position in the stream.
     * @return int The position in the filtered or raw stream depending on last read or write access type respectively or -1 if the stream does not support seeking.
     */
    public function Tell() {}

    /**
     * Check that the resource handle contains a valid PhpStream resource and cast the handle to PhpStream.
     * @param \Pchp\Core\PhpResource $handle A PhpResource passed to the PHP function.
     * @return \Pchp\Library\Streams\PhpStream The handle cast to PhpStream.
     */
    public static function GetValid($handle) {}

    /**
     * @return \Pchp\Library\Streams\StatStruct
     */
    public function Stat() {}

}
