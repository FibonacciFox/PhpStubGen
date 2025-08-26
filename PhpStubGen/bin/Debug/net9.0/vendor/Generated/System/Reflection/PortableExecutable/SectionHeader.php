<?php
declare(strict_types=1);

namespace System\Reflection\PortableExecutable;

/**
 * Stub generated from .NET type System.Reflection.PortableExecutable.SectionHeader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SectionHeader extends \System\ValueType
{
    /**
     * @var string
     */
    public $Name;

    /**
     * @var int
     */
    public $VirtualSize;

    /**
     * @var int
     */
    public $VirtualAddress;

    /**
     * @var int
     */
    public $SizeOfRawData;

    /**
     * @var int
     */
    public $PointerToRawData;

    /**
     * @var int
     */
    public $PointerToRelocations;

    /**
     * @var int
     */
    public $PointerToLineNumbers;

    /**
     * @var int
     */
    public $NumberOfRelocations;

    /**
     * @var int
     */
    public $NumberOfLineNumbers;

    /**
     * @var \System\Reflection\PortableExecutable\SectionCharacteristics
     */
    public $SectionCharacteristics;

}
