<?php
declare(strict_types=1);

namespace System\Reflection\PortableExecutable;

/**
 * Stub generated from .NET type System.Reflection.PortableExecutable.PEHeaders
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PEHeaders
{
    /**
     * @var int
     */
    public $MetadataStartOffset;

    /**
     * @var int
     */
    public $MetadataSize;

    /**
     * @var \System\Reflection\PortableExecutable\CoffHeader
     */
    public $CoffHeader;

    /**
     * @var int
     */
    public $CoffHeaderStartOffset;

    /**
     * @var bool
     */
    public $IsCoffOnly;

    /**
     * @var \System\Reflection\PortableExecutable\PEHeader
     */
    public $PEHeader;

    /**
     * @var int
     */
    public $PEHeaderStartOffset;

    /**
     * @var \System\Reflection\PortableExecutable\CorHeader
     */
    public $CorHeader;

    /**
     * @var int
     */
    public $CorHeaderStartOffset;

    /**
     * @var bool
     */
    public $IsConsoleApplication;

    /**
     * @var bool
     */
    public $IsDll;

    /**
     * @var bool
     */
    public $IsExe;

    /**
     * @param int $relativeVirtualAddress
     * @return int
     */
    public function GetContainingSectionIndex($relativeVirtualAddress) {}

}
