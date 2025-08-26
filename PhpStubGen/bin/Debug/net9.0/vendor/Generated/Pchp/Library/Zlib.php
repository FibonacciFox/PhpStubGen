<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Zlib
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Zlib
{
    /**
     * This function compress the given string using the DEFLATE data format.
     * @param array $data The data to deflate.
     * @param int $level The level of compression. Can be given as 0 for no compression up to 9 for maximum compression. If not given, the default compression level will be the default compression level of the zlib library.
     * @return \Pchp\Core\PhpString The deflated string or FALSE if an error occurred.
     */
    public static function gzdeflate($data, $level = null) {}

    /**
     * This function inflate a deflated string.
     * @param array $data The data compressed by gzdeflate().
     * @param int $length The maximum length of data to decode.
     * @return \Pchp\Core\PhpString The original uncompressed data or FALSE on error.  The function will return an error if the uncompressed data is more than 32768 times the length of the compressed input data or more than the optional parameter length.
     */
    public static function gzinflate($data, $length = null) {}

    /**
     * Closes the given gz-file pointer.
     * @param \Pchp\Core\PhpResource $zp The gz-file pointer. It must be valid, and must point to a file successfully opened by gzopen().
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function gzclose($zp) {}

    /**
     * Opens a gzip (.gz) file for reading or writing.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $filename The file name.
     * @param string $mode As in fopen() (rb or wb) but can also include a compression level (wb9) or a strategy: f for filtered data as in wb6f, h for Huffman only compression as in wb1h.
     * @param int $use_include_path You can set this optional parameter to 1, if you want to search for the file in the include_path too.
     * @return \Pchp\Core\PhpResource Returns a file pointer to the file opened, after that, everything you read from this file descriptor will be transparently decompressed and what you write gets compressed.If the open fails, the function returns FALSE.
     */
    public static function gzopen($ctx, $filename, $mode, $use_include_path = null) {}

    /**
     * Calls gzopen Opens a gzip (.gz) file for reading or writing. Some versions of linux have the function named differently, which is used in some PHP libraries
     * @param \Pchp\Core\Context $ctx
     * @param string $filename
     * @param string $mode
     * @param int $use_include_path
     * @return \Pchp\Core\PhpResource
     */
    public static function gzopen64($ctx, $filename, $mode, $use_include_path = null) {}

    /**
     * This function compress the given string using the ZLIB data format.
     * @param array $data The data to compress.
     * @param int $level The level of compression. Can be given as 0 for no compression up to 9 for maximum compression.
     * @return \Pchp\Core\PhpString The compressed string or FALSE if an error occurred.
     */
    public static function gzcompress($data, $level = null) {}

    /**
     * This function uncompress a compressed string.
     * @param array $data The data compressed by gzcompress().
     * @param int $length The maximum length of data to decode.
     * @return \Pchp\Core\PhpString The original uncompressed data or FALSE on error.  The function will return an error if the uncompressed data is more than 32768 times the length of the compressed input data or more than the optional parameter length.
     */
    public static function gzuncompress($data, $length = null) {}

    /**
     * This function returns a decoded version of the input data.
     * @param array $data The data to decode, encoded by gzencode().
     * @param int $length The maximum length of data to decode.
     * @return \Pchp\Core\PhpString The decoded string, or FALSE if an error occurred.
     */
    public static function gzdecode($data, $length = null) {}

    /**
     * This function returns a compressed version of the input data compatible with the output of the gzip program.
     * @param array $data The data to encode.
     * @param int $level The level of compression. Can be given as 0 for no compression up to 9 for maximum compression. If not given, the default compression level will be the default compression level of the zlib library.
     * @param int $encoding_mode The encoding mode. Can be FORCE_GZIP (the default) or FORCE_DEFLATE. If you use FORCE_DEFLATE, you get a standard zlib deflated string (inclusive zlib headers) after the gzip file header but without the trailing crc32 checksum.
     * @return \Pchp\Core\PhpString The encoded string, or FALSE if an error occurred.
     */
    public static function gzencode($data, $level = null, $encoding_mode = null) {}

    /**
     * Tests the given GZ file pointer for EOF.
     * @param \Pchp\Core\PhpResource $zp The gz-file pointer. It must be valid, and must point to a file successfully opened by gzopen().
     * @return bool Returns TRUE if the gz-file pointer is at EOF or an error occurs; otherwise returns FALSE.
     */
    public static function gzeof($zp) {}

    /**
     * Sets the file position indicator of the given gz-file pointer to the beginning of the file stream.
     * @param \Pchp\Core\PhpResource $zp The gz-file pointer. It must be valid, and must point to a file successfully opened by gzopen().
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function gzrewind($zp) {}

    /**
     * Sets the file position indicator for the given file pointer to the given offset byte into the file stream. Equivalent to calling (in C) gzseek(zp, offset, SEEK_SET).  If the file is opened for reading, this function is emulated but can be extremely slow. If the file is opened for writing, only forward seeks are supported; gzseek() then compresses a sequence of zeroes up to the new starting position.
     * @param \Pchp\Core\PhpResource $zp The gz-file pointer. It must be valid, and must point to a file successfully opened by gzopen().
     * @param int $offset The seeked offset.
     * @param int $whence whence values are: SEEK_SET (relative to origin), SEEK_CUR (relative to current position).
     * @return int Upon success, returns 0; otherwise, returns -1. Note that seeking past EOF is not considered an error.
     */
    public static function gzseek($zp, $offset, $whence = null) {}

    /**
     * Calls gzseek Some versions of linux have the function named differently, which is used in some PHP libraries
     * @param \Pchp\Core\PhpResource $zp
     * @param int $offset
     * @param int $whence
     * @return int
     */
    public static function gzseek64($zp, $offset, $whence = null) {}

    /**
     * Gets the position of the given file pointer; i.e., its offset into the uncompressed file stream.
     * @param \Pchp\Core\PhpResource $zp The gz-file pointer. It must be valid, and must point to a file successfully opened by gzopen().
     * @return int The position of the file pointer or FALSE if an error occurs.
     */
    public static function gztell($zp) {}

    /**
     * Gets the position of the given file pointer; i.e., its offset into the uncompressed file stream.  Some versions of linux have the function named differently, which is used in some PHP libraries
     * @param \Pchp\Core\PhpResource $zp
     * @return \System\Object
     */
    public static function gztell64($zp) {}

    /**
     * This function is identical to readgzfile(), except that it returns the file in an array.
     * @param \Pchp\Core\Context $ctx Current script context, passed automatically by the caller.
     * @param string $filename The file name.
     * @param int $use_include_path You can set this optional parameter to 1, if you want to search for the file in the include_path too.
     * @return \Pchp\Core\PhpArray An array containing the file, one line per cell.
     */
    public static function gzfile($ctx, $filename, $use_include_path = null) {}

    /**
     * Returns a string containing a single (uncompressed) character read from the given gz-file pointer.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpResource $zp The gz-file pointer. It must be valid, and must point to a file successfully opened by gzopen().
     * @return \Pchp\Core\PhpString The uncompressed character or FALSE on EOF (unlike gzeof()).
     */
    public static function gzgetc($ctx, $zp) {}

    /**
     * Gets a (uncompressed) string of up to length - 1 bytes read from the given file pointer. Reading ends when length - 1 bytes have been read, on a newline, or on EOF (whichever comes first).
     * @param \Pchp\Core\PhpResource $zp The gz-file pointer. It must be valid, and must point to a file successfully opened by gzopen().
     * @param int $length The length of data to get.
     * @return \Pchp\Core\PhpString The uncompressed string, or FALSE on error.
     */
    public static function gzgets($zp, $length = null) {}

    /**
     * Identical to gzgets(), except that gzgetss() attempts to strip any HTML and PHP tags from the text it reads.
     * @param \Pchp\Core\PhpResource $zp The gz-file pointer. It must be valid, and must point to a file successfully opened by gzopen().
     * @param int $length The length of data to get.
     * @param string $allowable_tags You can use this optional parameter to specify tags which should not be stripped.
     * @return string The uncompressed and striped string, or FALSE on error.
     */
    public static function gzgetss($zp, $length = null, $allowable_tags = null) {}

    /**
     * Reads to EOF on the given gz-file pointer from the current position and writes the (uncompressed) results to standard output.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpResource $zp The gz-file pointer. It must be valid, and must point to a file successfully opened by gzopen().
     * @return int The number of uncompressed characters read from gz and passed through to the input, or FALSE on error.
     */
    public static function gzpassthru($ctx, $zp) {}

    /**
     * This function is an alias of gzwrite(), which writes the contents of string to the given gz-file.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpResource $zp The gz-file pointer. It must be valid, and must point to a file successfully opened by gzopen().
     * @param \Pchp\Core\PhpString $str The string to write.
     * @param int $length The number of uncompressed bytes to write. If supplied, writing will stop after length (uncompressed) bytes have been written or the end of string is reached, whichever comes first.
     * @return int Returns the number of (uncompressed) bytes written to the given gz-file stream.
     */
    public static function gzputs($ctx, $zp, $str, $length = null) {}

    /**
     * Reads up to length bytes from the given gz-file pointer. Reading stops when length (uncompressed) bytes have been read or EOF is reached, whichever comes first.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpResource $zp The gz-file pointer. It must be valid, and must point to a file successfully opened by gzopen().
     * @param int $length The number of bytes to read.
     * @return \Pchp\Core\PhpString The data that have been read.
     */
    public static function gzread($ctx, $zp, $length) {}

    /**
     * Writes the contents of string to the given gz-file.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpResource $zp The gz-file pointer. It must be valid, and must point to a file successfully opened by gzopen().
     * @param \Pchp\Core\PhpString $str The string to write.
     * @param int $length The number of uncompressed bytes to write. If supplied, writing will stop after length (uncompressed) bytes have been written or the end of string is reached, whichever comes first.
     * @return int Returns the number of (uncompressed) bytes written to the given gz-file stream.
     */
    public static function gzwrite($ctx, $zp, $str, $length = null) {}

    /**
     * Reads a file, decompresses it and writes it to standard output.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $filename The file name. This file will be opened from the filesystem and its contents written to standard output.
     * @param int $use_include_path You can set this optional parameter to 1, if you want to search for the file in the include_path too.
     * @return int Returns the number of (uncompressed) bytes read from the file. If an error occurs, FALSE is returned and unless the function was called as @readgzfile, an error message is printed.
     */
    public static function readgzfile($ctx, $filename, $use_include_path = null) {}

    /**
     * Returns the coding type used for output compression.
     * @return string Possible return values are gzip, deflate, or FALSE.
     */
    public static function zlib_get_coding_type() {}

    /**
     * Compresses data by gzip compression.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpValue $data Data to be compressed.
     * @param int $mode Compression mode.
     * @return \Pchp\Core\PhpValue Compressed data or FALSE.
     */
    public static function ob_gzhandler($ctx, $data, $mode) {}

}
