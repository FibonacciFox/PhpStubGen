<?php
declare(strict_types=1);

namespace System\Reflection\PortableExecutable;

/**
 * Stub generated from .NET type System.Reflection.PortableExecutable.DebugDirectoryBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DebugDirectoryBuilder
{
    /**
     * @method void AddCodeViewEntry(string $pdbPath, \System\Reflection\Metadata\BlobContentId $pdbContentId, int $portablePdbVersion, int $age)
     */
    /**
     * @param \System\Reflection\PortableExecutable\DebugDirectoryEntryType $type
     * @param int $version
     * @param int $stamp
     * @return void
     */
    public function AddEntry($type, $version, $stamp) {}

    /**
     * @param string $pdbPath
     * @param \System\Reflection\Metadata\BlobContentId $pdbContentId
     * @param int $portablePdbVersion
     * @return void
     */
    public function AddCodeViewEntry($pdbPath, $pdbContentId, $portablePdbVersion) {}

    /**
     * @return void
     */
    public function AddReproducibleEntry() {}

    /**
     * @param \System\Reflection\Metadata\BlobBuilder $debugMetadata
     * @param int $portablePdbVersion
     * @return void
     */
    public function AddEmbeddedPortablePdbEntry($debugMetadata, $portablePdbVersion) {}

}
