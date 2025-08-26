<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.PhpPath
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PhpPath
{
    /**
     * @method int fscanf(\Pchp\Core\PhpResource $handle, string $format, \Pchp\Core\PhpAlias $arg, array $arguments)
     * @method \Pchp\Core\PhpString fgets(\Pchp\Core\PhpResource $handle, int $length)
     * @method string fgetss(\Pchp\Core\PhpResource $handle, int $length, string $allowableTags)
     * @method string basename(string $path, string $suffix)
     * @method string dirname(string $path, int $levels)
     */
    /**
     * Opens filename or URL using a registered StreamWrapper.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpAlias $http_response_header Optional. Outputs the response headers in case HTTP stream is opened.
     * @param string $path The file to be opened. The schema part of the URL specifies the wrapper to be used.
     * @param string $mode The read/write and text/binary file open mode.
     * @param \Pchp\Library\PhpPath\FileOpenOptions $flags If set to true, then the include path is searched for relative filenames too.
     * @param \Pchp\Core\PhpResource $context A script context to be provided to the StreamWrapper.
     * @return \Pchp\Core\PhpResource The file resource or false in case of failure.
     */
    public static function fopen($ctx, $http_response_header, $path, $mode, $flags = null, $context = null) {}

    /**
     * Creates a temporary file.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpResource
     */
    public static function tmpfile($ctx) {}

    /**
     * Close an open file pointer.
     * @param \Pchp\Core\PhpResource $handle A PhpResource passed to the PHP function.
     * @return bool True if successful.
     */
    public static function fclose($handle) {}

    /**
     * Tests for end-of-file on a file pointer.
     * @param \Pchp\Core\PhpResource $handle A PhpResource passed to the PHP function.
     * @return bool True if successful.
     */
    public static function feof($handle) {}

    /**
     * Flushes the output to a file.
     * @param \Pchp\Core\PhpResource $handle A PhpResource passed to the PHP function.
     * @return bool True if successful.
     */
    public static function fflush($handle) {}

    /**
     * Writes the string formatted using sprintf to the given stream.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpResource $handle A stream opened for writing.
     * @param string $format The format string. For details, see PHP manual.
     * @param array $arguments The arguments. See PHP manual for details. Besides, a type specifier "%C" is applicable. It converts an integer value to Unicode character.
     * @return int Number of characters written or false in case of an error.
     */
    public static function fprintf($ctx, $handle, $format, $arguments) {}

    /**
     * Writes the string formatted using sprintf to the given stream.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpResource $handle A stream opened for writing.
     * @param string $format The format string. For details, see PHP manual.
     * @param \Pchp\Core\PhpArray $arguments The arguments.
     * @return int Number of characters written or false in case of an error.
     */
    public static function vfprintf($ctx, $handle, $format, $arguments) {}

    /**
     * Parses input from a file according to a format.
     * @param \Pchp\Core\PhpResource $handle
     * @param string $format
     * @return \Pchp\Core\PhpArray A  containing the parsed values.
     */
    public static function fscanf($handle, $format) {}

    /**
     * @param string $input
     * @param \System\Char $delimiter
     * @param \System\Char $enclosure
     * @param \System\Char $escape
     * @return \Pchp\Core\PhpArray
     */
    public static function str_getcsv($input, $delimiter = null, $enclosure = null, $escape = null) {}

    /**
     * @param \Pchp\Core\PhpResource $handle
     * @param int $length
     * @param \System\Char $delimiter
     * @param \System\Char $enclosure
     * @param \System\Char $escape_char The escape character used in the CSV string.
     * @return \Pchp\Core\PhpValue Returns an indexed array containing the fields read. fgetcsv() returns NULL if an invalid handle is supplied or FALSE on other errors, including end of file.
     */
    public static function fgetcsv($handle, $length = null, $delimiter = null, $enclosure = null, $escape_char = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpResource $stream
     * @param \Pchp\Core\PhpArray $fields
     * @param \System\Char $separator
     * @param \System\Char $enclosure
     * @param string $escape
     * @param string $eol
     * @return int
     */
    public static function fputcsv($ctx, $stream, $fields, $separator = null, $enclosure = null, $escape = null, $eol = null) {}

    /**
     * Binary-safe file read.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpResource $handle A file stream opened for reading.
     * @param int $length Number of bytes to be read.
     * @return \Pchp\Core\PhpString The  or of the specified length depending on file access mode.
     */
    public static function fread($ctx, $handle, $length) {}

    /**
     * Gets character from file pointer.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpResource $handle A file stream opened for reading.
     * @return \Pchp\Core\PhpString A  or [] containing one character from the given stream or false on EOF.
     */
    public static function fgetc($ctx, $handle) {}

    /**
     * Binary-safe file write.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpResource $handle The file stream (opened for writing).
     * @param \Pchp\Core\PhpString $data The data to be written.
     * @param int $length If the length argument is given, writing will stop after length bytes have been written or the end of string is reached, whichever comes first.
     * @return int Returns the number of bytes written, or FALSE on error.
     */
    public static function fwrite($ctx, $handle, $data, $length = null) {}

    /**
     * Binary-safe file write. Alias for .
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpResource $handle The file stream (opened for writing).
     * @param \Pchp\Core\PhpString $data The data to be written.
     * @param int $length If the length argument is given, writing will stop after length bytes have been written or the end of string is reached, whichever comes first.
     * @return int Returns the number of bytes written, or FALSE on error.
     */
    public static function fputs($ctx, $handle, $data, $length = null) {}

    /**
     * Outputs all remaining data on a file pointer.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpResource $handle The file stream (opened for reading).
     * @return int Number of bytes written.
     */
    public static function fpassthru($ctx, $handle) {}

    /**
     * Reads a file and writes it to the output buffer.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path The file to open.
     * @param \Pchp\Library\PhpPath\FileOpenOptions $flags Searches for the file in the include_path if set to 1.
     * @param \Pchp\Core\PhpResource $context A  resource with additional information for the stream.
     * @return int Returns the number of bytes read from the file. If an error occurs, false is returned.
     */
    public static function readfile($ctx, $path, $flags = null, $context = null) {}

    /**
     * Gets one line of text from file pointer including the end-of-line character.
     * @param \Pchp\Core\PhpResource $handle The file stream opened for reading.
     * @return \Pchp\Core\PhpString A  or  containing the line of text or false in case of an error.
     */
    public static function fgets($handle) {}

    /**
     * Gets a whole line from file pointer and strips HTML tags.
     * @param \Pchp\Core\PhpResource $handle
     * @return string
     */
    public static function fgetss($handle) {}

    /**
     * Reads entire file into an array.
     * @param \Pchp\Core\Context $ctx
     * @param string $path
     * @param \Pchp\Library\PhpPath\FileOptions $flags
     * @param \Pchp\Core\PhpResource $context
     * @return \Pchp\Core\PhpArray
     */
    public static function file($ctx, $path, $flags = null, $context = null) {}

    /**
     * Reads entire file into a string.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpAlias $http_response_header
     * @param string $path
     * @param \Pchp\Library\PhpPath\FileOpenOptions $flags
     * @param \Pchp\Core\PhpResource $context
     * @param int $offset
     * @param int $maxLength
     * @return \Pchp\Core\PhpString
     */
    public static function file_get_contents($ctx, $http_response_header, $path, $flags = null, $context = null, $offset = null, $maxLength = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $path
     * @param \Pchp\Core\PhpValue $data
     * @param \Pchp\Library\PhpPath\WriteContentsOptions $flags
     * @param \Pchp\Core\PhpResource $context
     * @return int
     */
    public static function file_put_contents($ctx, $path, $data, $flags = null, $context = null) {}

    /**
     * Seeks on a file pointer.
     * @param \Pchp\Core\PhpResource $handle A file stream resource.
     * @param int $offset The number of bytes to seek.
     * @param int $whence The position in stream to seek from. May be one of the  flags.
     * @return int Upon success, returns 0; otherwise, returns -1. Note that seeking past EOF is not considered an error.
     */
    public static function fseek($handle, $offset, $whence = null) {}

    /**
     * Rewind the position of a file pointer.
     * @param \Pchp\Core\PhpResource $handle
     * @return bool
     */
    public static function rewind($handle) {}

    /**
     * Tells file pointer read/write position.
     * @param \Pchp\Core\PhpResource $handle A file stream resource.
     * @return int
     */
    public static function ftell($handle) {}

    /**
     * Truncates a file to a given length.
     * @param \Pchp\Core\PhpResource $handle
     * @param int $size
     * @return bool
     */
    public static function ftruncate($handle, $size) {}

    /**
     * Copies a file (even accross different stream wrappers).
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $source Source URL.
     * @param string $dest Destination URL.
     * @return bool true on success or false on failure.
     */
    public static function copy($ctx, $source, $dest) {}

    /**
     * Renames a file.
     * @param \Pchp\Core\Context $ctx
     * @param string $oldpath
     * @param string $newpath
     * @return bool
     */
    public static function rename($ctx, $oldpath, $newpath) {}

    /**
     * Deletes a file using a StreamWrapper corresponding to the given URL.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path An URL of a file to be deleted.
     * @param \Pchp\Core\PhpResource $context StreamContext.
     * @return bool True in case of success.
     */
    public static function unlink($ctx, $path, $context = null) {}

    /**
     * Portable advisory file locking.
     * @param \Pchp\Core\PhpResource $handle
     * @param int $operation
     * @return bool
     */
    public static function flock($handle, $operation) {}

    /**
     * Gives information about a file or symbolic link.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path Path to a file to stat.
     * @return \Pchp\Core\PhpArray A  containing the stat information.
     */
    public static function lstat($ctx, $path) {}

    /**
     * Gives information about a file.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path Path to a file to stat.
     * @return \Pchp\Core\PhpArray A  containing the stat information.
     */
    public static function stat($ctx, $path) {}

    /**
     * Gets information about a file using an open file pointer.
     * @param \Pchp\Core\PhpResource $handle
     * @return \Pchp\Core\PhpArray
     */
    public static function fstat($handle) {}

    /**
     * Remove all the cached stat() entries. Function has no return value.
     * @param bool $clear_realpath_cache
     * @param string $filename
     * @return void
     */
    public static function clearstatcache($clear_realpath_cache = null, $filename = null) {}

    /**
     * Checks whether a file or a directory exists.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path The file to be checked.
     * @return bool True if the file exists.
     */
    public static function file_exists($ctx, $path) {}

    /**
     * Sets access and modification time of file.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path The file to touch.
     * @param int $mtime The new modification time.
     * @param int $atime The desired access time.
     * @return bool true on success, false on failure.
     */
    public static function touch($ctx, $path, $mtime = null, $atime = null) {}

    /**
     * Given a string containing a directory, this function will return the number of free bytes on the corresponding filesystem or disk partition.
     * @param string $directory The directory specifying the filesystem or disk partition to be examined.
     * @return float Nuber of free bytes available or FALSE on an error.
     */
    public static function disk_free_space($directory) {}

    /**
     * Given a string containing a directory, this function will return the number of free bytes on the corresponding filesystem or disk partition.
     * @param string $directory The directory specifying the filesystem or disk partition to be examined.
     * @return float Nuber of free bytes available or FALSE on an error.
     */
    public static function diskfreespace($directory) {}

    /**
     * Given a string containing a directory, this function will return the number of total bytes on the corresponding filesystem or disk partition.
     * @param string $directory The directory specifying the filesystem or disk partition to be examined.
     * @return float Total nuber of bytes on the specified filesystem or disk partition or FALSE on an error.
     */
    public static function disk_total_space($directory) {}

    /**
     * Gets file type.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path
     * @return string
     */
    public static function filetype($ctx, $path) {}

    /**
     * Returns the time the file was last accessed, or false in case of an error. The time is returned as a Unix timestamp.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path The file to be probed.
     * @return int The file access time or -1 in case of failure.
     */
    public static function fileatime($ctx, $path) {}

    /**
     * Returns the time the file was created, or false in case of an error. The time is returned as a Unix timestamp.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path The file to be stat()ed.
     * @return int The file size or -1 in case of failure.
     */
    public static function filectime($ctx, $path) {}

    /**
     * Gets file group.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path The file to be stat()ed.
     * @return int The file size or false in case of failure.
     */
    public static function filegroup($ctx, $path) {}

    /**
     * Gets file inode.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path The file to be stat()ed.
     * @return int The file size or false in case of failure.
     */
    public static function fileinode($ctx, $path) {}

    /**
     * Returns the time the file was last modified, or false in case of an error. The time is returned as a Unix timestamp.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path The file to be stat()ed.
     * @return int The file modification time or false in case of failure.
     */
    public static function filemtime($ctx, $path) {}

    /**
     * Gets file owner.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path The file to be stat()ed.
     * @return int The user ID of the owner of the file, or false in case of an error.
     */
    public static function fileowner($ctx, $path) {}

    /**
     * Gets file permissions.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path The file to be stat()ed.
     * @return int Returns the permissions on the file, or false in case of an error.
     */
    public static function fileperms($ctx, $path) {}

    /**
     * Gets the file size.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path The file to be probed.
     * @return int The file size or false in case of failure.
     */
    public static function filesize($ctx, $path) {}

    /**
     * Tells whether the path is a directory.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path
     * @return bool
     */
    public static function is_dir($ctx, $path) {}

    /**
     * Tells whether the path is executable.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path
     * @return bool
     */
    public static function is_executable($ctx, $path) {}

    /**
     * Tells whether the path is a regular file and if it exists.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path
     * @return bool
     */
    public static function is_file($ctx, $path) {}

    /**
     * Tells whether the path is a symbolic link.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path
     * @return bool Always false
     */
    public static function is_link($ctx, $path) {}

    /**
     * Tells whether the path is readable.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path
     * @return bool
     */
    public static function is_readable($ctx, $path) {}

    /**
     * Tells whether the path is writable.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path The path argument may be a directory name allowing you to check if a directory is writeable.
     * @return bool Returns TRUE if the path exists and is writable.
     */
    public static function is_writeable($ctx, $path) {}

    /**
     * Tells whether the path is writable.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path The path argument may be a directory name allowing you to check if a directory is writeable.
     * @return bool Returns TRUE if the path exists and is writable.
     */
    public static function is_writable($ctx, $path) {}

    /**
     * Find path names matching a pattern.
     * @param \Pchp\Core\Context $ctx
     * @param string $pattern
     * @param \Pchp\Library\PhpPath\GlobOptions $flags
     * @return \Pchp\Core\PhpArray
     */
    public static function glob($ctx, $pattern, $flags = null) {}

    /**
     * Returns path component of path.
     * @param string $path A  containing a path to a file.
     * @return string The path conponent of the given .
     */
    public static function basename($path) {}

    /**
     * Returns directory name component of path.
     * @param string $path The full path.
     * @return string The directory portion of the given path.
     */
    public static function dirname($path) {}

    /**
     * Extracts part(s) from a specified path.
     * @param string $path The path to be parsed.
     * @param \Pchp\Library\PhpPath\PathInfoOptions $options Flags determining the result.
     * @return \Pchp\Core\PhpValue If  is  then returns array keyed by "dirname", "basename", and "extension". Otherwise, it returns string value containing a single part of the path.
     */
    public static function pathinfo($path, $options = null) {}

    /**
     * Creates a file with a unique path in the specified directory. If the directory does not exist, tempnam() may generate a file in the system's temporary directory, and return the name of that.
     * @param \Pchp\Core\Context $ctx The current runtime context.
     * @param string $dir The directory where the temporary file should be created.
     * @param string $prefix The prefix of the unique path.
     * @return string A unique path for a temporary file in the given .
     */
    public static function tempnam($ctx, $dir, $prefix) {}

    /**
     * Returns the path of the directory PHP stores temporary files in by default.
     * @return string Returns the path of the temporary directory.
     */
    public static function sys_get_temp_dir() {}

    /**
     * Returns canonicalized absolute path name.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path Arbitrary path.
     * @return string The given  combined with the current working directory or false if the path is invalid or doesn't exists.
     */
    public static function realpath($ctx, $path) {}

}
