<?php
declare(strict_types=1);

namespace System\Reflection\PortableExecutable;

/**
 * Stub generated from .NET type System.Reflection.PortableExecutable.PEReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PEReader implements \System\IDisposable
{
    /**
     * @var bool
     */
    public $IsLoadedImage;

    /**
     * @var \System\Reflection\PortableExecutable\PEHeaders
     */
    public $PEHeaders;

    /**
     * @var bool
     */
    public $IsEntireImageAvailable;

    /**
     * @var bool
     */
    public $HasMetadata;

    /**
     * @method \System\Reflection\PortableExecutable\PEMemoryBlock GetSectionData(string $sectionName)
     */
    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return \System\Reflection\PortableExecutable\PEMemoryBlock
     */
    public function GetEntireImage() {}

    /**
     * @return \System\Reflection\PortableExecutable\PEMemoryBlock
     */
    public function GetMetadata() {}

    /**
     * @param int $relativeVirtualAddress
     * @return \System\Reflection\PortableExecutable\PEMemoryBlock
     */
    public function GetSectionData($relativeVirtualAddress) {}

    /**
     * @param \System\Reflection\PortableExecutable\DebugDirectoryEntry $entry
     * @return \System\Reflection\PortableExecutable\CodeViewDebugDirectoryData
     */
    public function ReadCodeViewDebugDirectoryData($entry) {}

    /**
     * @param \System\Reflection\PortableExecutable\DebugDirectoryEntry $entry
     * @return \System\Reflection\PortableExecutable\PdbChecksumDebugDirectoryData
     */
    public function ReadPdbChecksumDebugDirectoryData($entry) {}

    /**
     * @param \System\Reflection\PortableExecutable\DebugDirectoryEntry $entry
     * @return \System\Reflection\Metadata\MetadataReaderProvider
     */
    public function ReadEmbeddedPortablePdbDebugDirectoryData($entry) {}

}
