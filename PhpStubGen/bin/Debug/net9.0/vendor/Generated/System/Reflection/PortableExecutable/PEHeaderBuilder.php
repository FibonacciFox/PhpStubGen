<?php
declare(strict_types=1);

namespace System\Reflection\PortableExecutable;

/**
 * Stub generated from .NET type System.Reflection.PortableExecutable.PEHeaderBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PEHeaderBuilder
{
    /**
     * @var \System\Reflection\PortableExecutable\Machine
     */
    public $Machine;

    /**
     * @var \System\Reflection\PortableExecutable\Characteristics
     */
    public $ImageCharacteristics;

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
     * @return \System\Reflection\PortableExecutable\PEHeaderBuilder
     */
    public static function CreateExecutableHeader() {}

    /**
     * @return \System\Reflection\PortableExecutable\PEHeaderBuilder
     */
    public static function CreateLibraryHeader() {}

}
