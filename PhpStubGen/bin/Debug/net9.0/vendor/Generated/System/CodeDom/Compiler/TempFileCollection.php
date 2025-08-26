<?php
declare(strict_types=1);

namespace System\CodeDom\Compiler;

/**
 * Stub generated from .NET type System.CodeDom.Compiler.TempFileCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a collection of temporary files.
 */
class TempFileCollection implements \System\Collections\ICollection, \System\IDisposable
{
    /**
     * @var int
     * Gets the number of files in the collection.
     */
    public $Count;

    /**
     * @var string
     * Gets the temporary directory to store the temporary files in.
     */
    public $TempDir;

    /**
     * @var string
     * Gets the full path to the base file name, without a file name extension, on the temporary directory path, that is used to generate temporary file names for the collection.
     */
    public $BasePath;

    /**
     * @var bool
     * Gets or sets a value indicating whether to keep the files, by default, when the  method is called or the collection is disposed.
     */
    public $KeepFiles;

    /**
     * @method string AddExtension(string $fileExtension, bool $keepFile)
     */
    /**
     * Adds a file name with the specified file name extension to the collection.
     * @param string $fileExtension The file name extension for the auto-generated temporary file name to add to the collection.
     * @return string A file name with the specified extension that was just added to the collection.
     */
    public function AddExtension($fileExtension) {}

    /**
     * Adds the specified file to the collection, using the specified value indicating whether to keep the file after the collection is disposed or when the  method is called.
     * @param string $fileName The name of the file to add to the collection.
     * @param bool $keepFile if the file should be kept after use;  if the file should be deleted.
     * @return void
     */
    public function AddFile($fileName, $keepFile) {}

    /**
     * Gets an enumerator that can enumerate the members of the collection.
     * @return \System\Collections\IEnumerator An  that contains the collection's members.
     */
    public function GetEnumerator() {}

    /**
     * Copies the members of the collection to the specified string, beginning at the specified index.
     * @param array $fileNames The array of strings to copy to.
     * @param int $start The index of the array to begin copying to.
     * @return void
     */
    public function CopyTo($fileNames, $start) {}

    /**
     * Deletes the temporary files within this collection that were not marked to be kept.
     * @return void
     */
    public function Delete() {}

    /**
     * @return int
     */
    public function get_Count() {}

    /**
     * @return \System\Object
     */
    public function get_SyncRoot() {}

    /**
     * @return bool
     */
    public function get_IsSynchronized() {}

    /**
     * @return void
     */
    public function Dispose() {}

}
