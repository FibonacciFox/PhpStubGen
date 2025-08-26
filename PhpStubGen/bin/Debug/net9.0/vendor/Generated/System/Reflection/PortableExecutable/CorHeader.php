<?php
declare(strict_types=1);

namespace System\Reflection\PortableExecutable;

/**
 * Stub generated from .NET type System.Reflection.PortableExecutable.CorHeader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class CorHeader
{
    /**
     * @var int
     */
    public $MajorRuntimeVersion;

    /**
     * @var int
     */
    public $MinorRuntimeVersion;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $MetadataDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\CorFlags
     */
    public $Flags;

    /**
     * @var int
     */
    public $EntryPointTokenOrRelativeVirtualAddress;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $ResourcesDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $StrongNameSignatureDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $CodeManagerTableDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $VtableFixupsDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $ExportAddressTableJumpsDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $ManagedNativeHeaderDirectory;

}
