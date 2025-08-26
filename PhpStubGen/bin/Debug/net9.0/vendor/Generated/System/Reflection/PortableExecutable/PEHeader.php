<?php
declare(strict_types=1);

namespace System\Reflection\PortableExecutable;

/**
 * Stub generated from .NET type System.Reflection.PortableExecutable.PEHeader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PEHeader
{
    /**
     * @var \System\Reflection\PortableExecutable\PEMagic
     */
    public $Magic;

    /**
     * @var int
     */
    public $MajorLinkerVersion;

    /**
     * @var int
     */
    public $MinorLinkerVersion;

    /**
     * @var int
     */
    public $SizeOfCode;

    /**
     * @var int
     */
    public $SizeOfInitializedData;

    /**
     * @var int
     */
    public $SizeOfUninitializedData;

    /**
     * @var int
     */
    public $AddressOfEntryPoint;

    /**
     * @var int
     */
    public $BaseOfCode;

    /**
     * @var int
     */
    public $BaseOfData;

    /**
     * @var int
     */
    public $ImageBase;

    /**
     * @var int
     */
    public $SectionAlignment;

    /**
     * @var int
     */
    public $FileAlignment;

    /**
     * @var int
     */
    public $MajorOperatingSystemVersion;

    /**
     * @var int
     */
    public $MinorOperatingSystemVersion;

    /**
     * @var int
     */
    public $MajorImageVersion;

    /**
     * @var int
     */
    public $MinorImageVersion;

    /**
     * @var int
     */
    public $MajorSubsystemVersion;

    /**
     * @var int
     */
    public $MinorSubsystemVersion;

    /**
     * @var int
     */
    public $SizeOfImage;

    /**
     * @var int
     */
    public $SizeOfHeaders;

    /**
     * @var int
     */
    public $CheckSum;

    /**
     * @var \System\Reflection\PortableExecutable\Subsystem
     */
    public $Subsystem;

    /**
     * @var \System\Reflection\PortableExecutable\DllCharacteristics
     */
    public $DllCharacteristics;

    /**
     * @var int
     */
    public $SizeOfStackReserve;

    /**
     * @var int
     */
    public $SizeOfStackCommit;

    /**
     * @var int
     */
    public $SizeOfHeapReserve;

    /**
     * @var int
     */
    public $SizeOfHeapCommit;

    /**
     * @var int
     */
    public $NumberOfRvaAndSizes;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $ExportTableDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $ImportTableDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $ResourceTableDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $ExceptionTableDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $CertificateTableDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $BaseRelocationTableDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $DebugTableDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $CopyrightTableDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $GlobalPointerTableDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $ThreadLocalStorageTableDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $LoadConfigTableDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $BoundImportTableDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $ImportAddressTableDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $DelayImportTableDirectory;

    /**
     * @var \System\Reflection\PortableExecutable\DirectoryEntry
     */
    public $CorHeaderTableDirectory;

}
