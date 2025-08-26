<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.PhpZip
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Zip Functions.
 */
abstract class PhpZip
{
    /**
     * Opens a new zip archive for reading.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $filename The file name of the ZIP archive to open.
     * @return \Pchp\Core\PhpValue Returns a resource handle for later use with and  or returns the number of error if does not exist or in case of other error.
     */
    public static function zip_open($ctx, $filename) {}

    /**
     * Closes the given ZIP file archive.
     * @param \Pchp\Library\ZipArchiveResource $zip A ZIP file previously opened with .
     * @return void
     */
    public static function zip_close($zip) {}

    /**
     * Reads the next entry in a zip file archive.
     * @param \Pchp\Library\ZipArchiveResource $zip A ZIP file previously opened with .
     * @return \Pchp\Core\PhpValue Returns a directory entry resource for later use with the zip_entry_... functions, or FALSE if there are no more entries to read, or an error code if an error occurred.
     */
    public static function zip_read($zip) {}

    /**
     * Returns the name of the specified directory entry.
     * @param \Pchp\Library\ZipEntryResource $zip_entry A directory entry returned by .
     * @return string The name of the directory entry.
     */
    public static function zip_entry_name($zip_entry) {}

    /**
     * Returns the actual size of the specified directory entry.
     * @param \Pchp\Library\ZipEntryResource $zip_entry A directory entry returned by .
     * @return int The size of the directory entry.
     */
    public static function zip_entry_filesize($zip_entry) {}

    /**
     * Returns the compressed size of the specified directory entry.
     * @param \Pchp\Library\ZipEntryResource $zip_entry A directory entry returned by .
     * @return int The compressed size.
     */
    public static function zip_entry_compressedsize($zip_entry) {}

    /**
     * Returns the compression method of the specified directory entry.
     * @param \Pchp\Library\ZipEntryResource $zip_entry A directory entry returned by .
     * @return string The compression method.
     */
    public static function zip_entry_compressionmethod($zip_entry) {}

    /**
     * Opens a directory entry in a zip file for reading.
     * @param \Pchp\Library\ZipArchiveResource $zip A valid resource handle returned by .
     * @param \Pchp\Library\ZipEntryResource $zip_entry A directory entry returned by .
     * @param string $mode Ignored, only binary read is supported.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function zip_entry_open($zip, $zip_entry, $mode = null) {}

    /**
     * Closes the specified directory entry.
     * @param \Pchp\Library\ZipEntryResource $zip_entry A directory entry previously opened with .
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function zip_entry_close($zip_entry) {}

    /**
     * Reads from an open directory entry.
     * @param \Pchp\Library\ZipEntryResource $zip_entry A directory entry returned by .
     * @param int $length The number of bytes to return.
     * @return \Pchp\Core\PhpValue Returns the data read, empty string or NULL on end of a file and on error.
     */
    public static function zip_entry_read($zip_entry, $length = null) {}

}
