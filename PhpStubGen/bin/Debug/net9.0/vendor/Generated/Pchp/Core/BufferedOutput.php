<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.BufferedOutput
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides output buffering functionality.
 */
class BufferedOutput extends \System\IO\TextWriter
{
    /**
     * @var \System\IO\TextWriter
     * The writer through which character data will be written.
     */
    public $CharSink;

    /**
     * @var \System\IO\Stream
     * The stream through which binary data will be written.
     */
    public $ByteSink;

    /**
     * @var \System\Text\Encoding
     * Encoding used to convert between single-byte string and Unicode string.
     */
    public $Encoding;

    /**
     * @var \Pchp\Core\BufferedOutputStream
     * The buffered binary stream used as for loading binary data to buffers.
     */
    public $Stream;

    /**
     * @var int
     * Current buffer level starting from 1. Zero if buffering is disabled.
     */
    public $Level;

    /**
     * @var int
     * The total length of data written to the current level of buffering. Returns -1 if buffering is disabled.
     */
    public $Length;

    /**
     * @method void SetUserData(\System\Object $data, int $levelIndex)
     * @method void SetFilter(\Pchp\Core\IPhpCallable $filter, int $levelIndex)
     * @method \Pchp\Core\IPhpCallable GetFilter(int $levelIndex)
     * @method void WriteBytes(array $value, int $index, int $count)
     * @method void Write(array $value, int $index, int $count)
     * @method void Write(\System\Char $value)
     * @method void Write(string $value)
     */
    /**
     * Adds a new level of buffering on the top of the levels stack.
     * @return int
     */
    public function IncreaseLevel() {}

    /**
     * Destroys the top level of buffering.
     * @param bool $flush Whether to flush data on the current level. Data will be discarded if not set.
     * @return int
     */
    public function DecreaseLevel($flush) {}

    /**
     * Assignes the arbitrary data to the current level of buffering.
     * @param \System\Object $data The reference to data.
     * @return void
     */
    public function SetUserData($data) {}

    /**
     * Assignes the filtering callback to the current level of buffering.
     * @param \Pchp\Core\IPhpCallable $filter The filter. Null reference means no filter.
     * @return void
     */
    public function SetFilter($filter) {}

    /**
     * Gets the filtering callback defined on the current level of buffering.
     * @return \Pchp\Core\IPhpCallable The callback or null if no filter has been defined.
     */
    public function GetFilter() {}

    /**
     * Set the level name.
     * @param int $levelIndex Index of the level from 1.
     * @param string $levelName New name of the level.
     * @return void
     */
    public function SetLevelName($levelIndex, $levelName) {}

    /**
     * Get the name of the level. If the level name is null, the filter.ToString() is used.
     * @param int $levelIndex Index of the level from 1.
     * @return string
     */
    public function GetLevelName($levelIndex) {}

    /**
     * Discards data on the current level of buffering.
     * @return void
     */
    public function Clean() {}

    /**
     * Flushes all data from all buffers to sinks. Discards all data and all levels of buffering. Disables output buffering.
     * @return void
     */
    public function FlushAll() {}

    /**
     * Flushes data on current level of buffering to sinks or to the previous level and discards them.
     * @return void
     */
    public function FlushLevel() {}

    /**
     * @return void
     */
    public function Flush() {}

    /**
     * Gets a content of buffers on current buffering level.
     * @return \Pchp\Core\PhpString The content as  or array of s or a null reference if output buffering is disabled.
     */
    public function GetContent() {}

    /**
     * Writes an array of bytes to the output buffer.
     * @param array $value Bytes to be written.
     * @return void
     */
    public function WriteBytes($value) {}

    /**
     * Writes a subarray of characters to the output buffer.
     * @param array $value Characters to be written.
     * @return void
     */
    public function Write($value) {}

    /**
     * Find level index by the filter callback.
     * @param \Pchp\Core\IPhpCallable $filter
     * @return int
     */
    public function FindLevelByFilter($filter) {}

}
