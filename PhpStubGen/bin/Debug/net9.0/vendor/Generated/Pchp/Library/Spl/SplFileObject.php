<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.SplFileObject
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SplFileObject extends \Pchp\Library\Spl\SplFileInfo implements \Pchp\Library\Spl\SeekableIterator, \Pchp\Library\Spl\RecursiveIterator
{
    /**
     * @method \Pchp\Core\PhpValue fscanf(string $format, \Pchp\Core\PhpAlias $arg, array $args)
     */
    /**
     * @param string $file_name
     * @param string $open_mode
     * @param bool $use_include_path
     * @param \Pchp\Core\PhpResource $context
     * @return void
     */
    public function __construct($file_name, $open_mode = null, $use_include_path = null, $context = null) {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function current() {}

    /**
     * Get line number.
     * @return \Pchp\Core\PhpValue
     */
    public function key() {}

    /**
     * @return void
     */
    public function next() {}

    /**
     * @return void
     */
    public function rewind() {}

    /**
     * Seek to specified line.
     * @param int $line_pos Zero-based line number.
     * @return void
     */
    public function seek($line_pos) {}

    /**
     * @return bool
     */
    public function valid() {}

    /**
     * @return \Pchp\Library\Spl\RecursiveIterator
     */
    public function getChildren() {}

    /**
     * @return bool
     */
    public function hasChildren() {}

    /**
     * @return bool
     */
    public function eof() {}

    /**
     * @return bool
     */
    public function fflush() {}

    /**
     * @return \Pchp\Core\PhpString
     */
    public function fgetc() {}

    /**
     * @param \System\Char $delimiter
     * @param \System\Char $enclosure
     * @param \System\Char $escape
     * @return \Pchp\Core\PhpArray
     */
    public function fgetcsv($delimiter = null, $enclosure = null, $escape = null) {}

    /**
     * @return \Pchp\Core\PhpString
     */
    public function fgets() {}

    /**
     * @param string $allowable_tags
     * @return string
     */
    public function fgetss($allowable_tags = null) {}

    /**
     * @return int
     */
    public function fpassthru() {}

    /**
     * @param \Pchp\Core\PhpArray $fields
     * @param \System\Char $delimiter
     * @param \System\Char $enclosure
     * @return int
     */
    public function fputcsv($fields, $delimiter = null, $enclosure = null) {}

    /**
     * @param int $length
     * @return \Pchp\Core\PhpString
     */
    public function fread($length) {}

    /**
     * @param string $format
     * @return \Pchp\Core\PhpValue
     */
    public function fscanf($format) {}

    /**
     * @param int $offset
     * @param int $whence
     * @return int
     */
    public function fseek($offset, $whence = null) {}

    /**
     * @return \Pchp\Core\PhpArray
     */
    public function fstat() {}

    /**
     * @return int
     */
    public function ftell() {}

    /**
     * @param int $size
     * @return bool
     */
    public function ftruncate($size) {}

    /**
     * @param \Pchp\Core\PhpString $data
     * @param int $length
     * @return int
     */
    public function fwrite($data, $length = null) {}

    /**
     * @return \Pchp\Core\PhpArray
     */
    public function getCsvControl() {}

    /**
     * @return int
     */
    public function getFlags() {}

    /**
     * @return int
     */
    public function getMaxLineLen() {}

    /**
     * @param \System\Char $delimiter
     * @param \System\Char $enclosure
     * @param \System\Char $escape
     * @return void
     */
    public function setCsvControl($delimiter = null, $enclosure = null, $escape = null) {}

    /**
     * @param int $flags
     * @return void
     */
    public function setFlags($flags) {}

    /**
     * @param int $max_len
     * @return void
     */
    public function setMaxLineLen($max_len) {}

    /**
     * @return \Pchp\Core\PhpString
     */
    public function getCurrentLine() {}

}
