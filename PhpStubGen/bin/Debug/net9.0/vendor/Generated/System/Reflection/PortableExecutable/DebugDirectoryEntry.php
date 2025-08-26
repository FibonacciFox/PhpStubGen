<?php
declare(strict_types=1);

namespace System\Reflection\PortableExecutable;

/**
 * Stub generated from .NET type System.Reflection.PortableExecutable.DebugDirectoryEntry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DebugDirectoryEntry extends \System\ValueType
{
    /**
     * @var int
     */
    public $Stamp;

    /**
     * @var int
     */
    public $MajorVersion;

    /**
     * @var int
     */
    public $MinorVersion;

    /**
     * @var \System\Reflection\PortableExecutable\DebugDirectoryEntryType
     */
    public $Type;

    /**
     * @var int
     */
    public $DataSize;

    /**
     * @var int
     */
    public $DataRelativeVirtualAddress;

    /**
     * @var int
     */
    public $DataPointer;

    /**
     * @var bool
     */
    public $IsPortableCodeView;

}
