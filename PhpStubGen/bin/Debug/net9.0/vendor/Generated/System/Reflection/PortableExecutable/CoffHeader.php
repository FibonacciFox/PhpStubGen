<?php
declare(strict_types=1);

namespace System\Reflection\PortableExecutable;

/**
 * Stub generated from .NET type System.Reflection.PortableExecutable.CoffHeader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class CoffHeader
{
    /**
     * @var \System\Reflection\PortableExecutable\Machine
     */
    public $Machine;

    /**
     * @var int
     */
    public $NumberOfSections;

    /**
     * @var int
     */
    public $TimeDateStamp;

    /**
     * @var int
     */
    public $PointerToSymbolTable;

    /**
     * @var int
     */
    public $NumberOfSymbols;

    /**
     * @var int
     */
    public $SizeOfOptionalHeader;

    /**
     * @var \System\Reflection\PortableExecutable\Characteristics
     */
    public $Characteristics;

}
