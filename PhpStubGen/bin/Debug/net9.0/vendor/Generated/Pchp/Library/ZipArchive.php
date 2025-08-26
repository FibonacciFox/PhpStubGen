<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.ZipArchive
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A file archive, compressed with Zip.
 */
class ZipArchive implements \Pchp\Library\Spl\Countable
{
    /**
     * @var int
     * Status of the Zip Archive.
     */
    public $status;

    /**
     * @var int
     * System status of the Zip Archive.
     */
    public $statusSys;

    /**
     * @var int
     * Number of files in archive.
     */
    public $numFiles;

    /**
     * @var string
     * File name in the file system.
     */
    public $filename;

    /**
     * @var string
     * Comment for the archive.
     */
    public $comment;

    /**
     * @method bool addFromString(\Pchp\Core\Context $ctx, string $localname, string $contents)
     */
    /**
     * Counts the number of files in the achive.
     * @return int
     */
    public function count() {}

    /**
     * Returns the status error message, system and/or zip messages.
     * @return string A string with the status message on success or FALSE on failure.
     */
    public function getStatusString() {}

    /**
     * Open a ZIP file archive.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $filename The file name of the ZIP archive to open.
     * @param int $flags The mode to use to open the archive.
     * @return \Pchp\Core\PhpValue TRUE on success or the error code.
     */
    public function open($ctx, $filename, $flags = null) {}

    /**
     * Close opened or created archive and save changes.
     * @return bool TRUE on success or FALSE on failure.
     */
    public function close() {}

    /**
     * Extract the complete archive to the specified destination.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $destination Location where to extract the files.
     * @param \Pchp\Core\PhpValue $entries The entries to extract, currently not supported.
     * @return bool TRUE on success or FALSE on failure.
     */
    public function extractTo($ctx, $destination, $entries = null) {}

    /**
     * Adds an empty directory in the archive.
     * @param string $dirname The directory to add.
     * @return bool TRUE on success or FALSE on failure.
     */
    public function addEmptyDir($dirname) {}

    /**
     * Adds a file to a ZIP archive from a given path.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $filename The path to the file to add.
     * @param string $localname If supplied, this is the local name inside the ZIP archive that will override the filename.
     * @param int $start For partial copy, start position.
     * @param int $length For partial copy, length to be copied, if 0 or -1 the whole file (starting from ) is used.
     * @return bool TRUE on success or FALSE on failure.
     */
    public function addFile($ctx, $filename, $localname = null, $start = null, $length = null) {}

    /**
     * Add a file to a ZIP archive using its contents.
     * @param string $localname The name of the entry to create.
     * @param array $contents The contents to use to create the entry. It is used in a binary safe mode.
     * @return bool TRUE on success or FALSE on failure.
     */
    public function addFromString($localname, $contents) {}

    /**
     * Currently not supported.
     * @param string $pattern
     * @param int $flags
     * @param \Pchp\Core\PhpArray $options
     * @return bool
     */
    public function addGlob($pattern, $flags = null, $options = null) {}

    /**
     * Currently not supported.
     * @param string $pattern
     * @param string $path
     * @param \Pchp\Core\PhpArray $options
     * @return bool
     */
    public function addPattern($pattern, $path = null, $options = null) {}

    /**
     * Delete an entry in the archive using its name.
     * @param string $name Name of the entry to delete.
     * @return bool TRUE on success or FALSE on failure.
     */
    public function deleteName($name) {}

    /**
     * Delete an entry in the archive using its index.
     * @param int $index Index of the entry to delete.
     * @return bool TRUE on success or FALSE on failure.
     */
    public function deleteIndex($index) {}

    /**
     * Returns the index of the entry in the archive.
     * @param string $name The name of the entry to look up.
     * @param int $flags The flags are specified by ORing the following values, or 0 for none of them: , .
     * @return int The index of the entry on success or FALSE on failure.
     */
    public function locateName($name, $flags = null) {}

    /**
     * Returns the name of an entry using its index.
     * @param int $index Index of the entry.
     * @param int $flags Currently not supported.
     * @return string The name on success or FALSE on failure.
     */
    public function getNameIndex($index, $flags = null) {}

    /**
     * The function obtains information about the entry defined by its index.
     * @param int $index Index of the entry.
     * @param int $flags Currently not supported.
     * @return \Pchp\Core\PhpArray An array containing the entry details or FALSE on failure.
     */
    public function statIndex($index, $flags = null) {}

    /**
     * The function obtains information about the entry defined by its index.
     * @param string $name Name of the entry.
     * @param int $flags The flags argument specifies how the name lookup should be done.
     * @return \Pchp\Core\PhpArray An array containing the entry details or FALSE on failure.
     */
    public function statName($name, $flags = null) {}

    /**
     * Returns the entry contents using its index.
     * @param int $index Index of the entry.
     * @param int $length The length to be read from the entry. If 0, then the entire entry is read.
     * @param int $flags Currently not supported.
     * @return \Pchp\Core\PhpString The contents of the entry on success or FALSE on failure.
     */
    public function getFromIndex($index, $length = null, $flags = null) {}

    /**
     * Returns the entry contents using its index.
     * @param string $name Name of the entry.
     * @param int $length The length to be read from the entry. If 0, then the entire entry is read.
     * @param int $flags The flags argument specifies how the name lookup should be done.
     * @return \Pchp\Core\PhpString The contents of the entry on success or FALSE on failure.
     */
    public function getFromName($name, $length = null, $flags = null) {}

    /**
     * Get a file handler to the entry defined by its name. For now it only supports read operations.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $name The name of the entry to use.
     * @return \Pchp\Library\Streams\PhpStream A file pointer (resource) on success or FALSE on failure.
     */
    public function getStream($ctx, $name) {}

    /**
     * Currently not supported.
     * @param int $flags
     * @return bool
     */
    public function getArchiveComment($flags = null) {}

    /**
     * Currently not supported.
     * @param int $index
     * @param int $flags
     * @return bool
     */
    public function getCommentIndex($index, $flags = null) {}

    /**
     * Currently not supported.
     * @param string $name
     * @param int $flags
     * @return bool
     */
    public function getCommentName($name, $flags = null) {}

    /**
     * Currently not supported.
     * @param string $comment
     * @return bool
     */
    public function setArchiveComment($comment) {}

    /**
     * Currently not supported.
     * @param int $index
     * @param string $comment
     * @return bool
     */
    public function setCommentIndex($index, $comment) {}

    /**
     * Currently not supported.
     * @param string $name
     * @param string $comment
     * @return bool
     */
    public function setCommentName($name, $comment) {}

    /**
     * Currently not supported.
     * @param int $index
     * @param string $method
     * @param string $password
     * @return bool
     */
    public function setEncryptionIndex($index, $method, $password = null) {}

    /**
     * Currently not supported.
     * @param string $name
     * @param string $method
     * @param string $password
     * @return bool
     */
    public function setEncryptionName($name, $method, $password = null) {}

    /**
     * Currently not supported.
     * @param int $index
     * @param int $opsys
     * @param int $attr
     * @param int $flags
     * @return bool
     */
    public function setExternalAttributesIndex($index, $opsys, $attr, $flags = null) {}

    /**
     * Currently not supported.
     * @param string $name
     * @param int $opsys
     * @param int $attr
     * @param int $flags
     * @return bool
     */
    public function setExternalAttributesName($name, $opsys, $attr, $flags = null) {}

    /**
     * Currently not supported.
     * @param int $index
     * @param int $comp_method
     * @param int $comp_flags
     * @return bool
     */
    public function setCompressionIndex($index, $comp_method, $comp_flags = null) {}

    /**
     * Currently not supported.
     * @param string $name
     * @param int $comp_method
     * @param int $comp_flags
     * @return bool
     */
    public function setCompressionName($name, $comp_method, $comp_flags = null) {}

    /**
     * Currently not supported.
     * @param string $password
     * @return bool
     */
    public function setPassword($password) {}

    /**
     * Currently not supported.
     * @return bool
     */
    public function unchangeAll() {}

    /**
     * Currently not supported.
     * @return bool
     */
    public function unchangeArchive() {}

    /**
     * Currently not supported.
     * @param int $index
     * @return bool
     */
    public function unchangeIndex($index) {}

    /**
     * Currently not supported.
     * @param string $name
     * @return bool
     */
    public function unchangeName($name) {}

    /**
     * Currently not supported.
     * @param string $name
     * @param string $newname
     * @return bool
     */
    public function renameName($name, $newname) {}

    /**
     * Currently not supported.
     * @param int $index
     * @param string $newname
     * @return bool
     */
    public function renameIndex($index, $newname) {}

}
