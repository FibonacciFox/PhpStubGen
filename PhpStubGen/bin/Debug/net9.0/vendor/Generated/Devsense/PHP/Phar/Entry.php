<?php
declare(strict_types=1);

namespace Devsense\PHP\Phar;

/**
 * Stub generated from .NET type Devsense.PHP.Phar.Entry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Entry
{
    /**
     * @var \Devsense\PHP\Phar\Entry\EntryFlags
     */
    public $Compression;

    /**
     * @var bool
     */
    public $IsCompressed;

    /**
     * @var bool
     */
    public $IsDirectory;

    /**
     * @var bool
     */
    public $IsFile;

    /**
     * @var string
     */
    public $Name;

    /**
     * @var string
     */
    public $Code;

    /**
     * @param \System\IO\BinaryReader $reader
     * @param bool $supportsDir
     * @return \Devsense\PHP\Phar\Entry
     */
    public static function CreateEntry($reader, $supportsDir) {}

}
