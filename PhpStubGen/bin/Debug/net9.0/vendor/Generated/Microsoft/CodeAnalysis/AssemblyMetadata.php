<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.AssemblyMetadata
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an immutable snapshot of assembly CLI metadata.
 */
class AssemblyMetadata extends \Microsoft\CodeAnalysis\Metadata
{
    /**
     * @var \Microsoft\CodeAnalysis\MetadataImageKind
     * Returns the metadata kind.
     */
    public $Kind;

    /**
     * @method \Microsoft\CodeAnalysis\AssemblyMetadata CreateFromStream(\System\IO\Stream $peStream, \System\Reflection\PortableExecutable\PEStreamOptions $options)
     * @method \Microsoft\CodeAnalysis\AssemblyMetadata Create(array $modules)
     */
    /**
     * Creates a single-module assembly.
     * @param \System\IO\Stream $peStream Manifest module PE image stream.
     * @param bool $leaveOpen False to close the stream upon disposal of the metadata.
     * @return \Microsoft\CodeAnalysis\AssemblyMetadata
     */
    public static function CreateFromStream($peStream, $leaveOpen = null) {}

    /**
     * Finds all modules of an assembly on a specified path and builds an instance of  that represents them.
     * @param string $path The full path to the assembly on disk.
     * @return \Microsoft\CodeAnalysis\AssemblyMetadata
     */
    public static function CreateFromFile($path) {}

    /**
     * Creates a single-module assembly.
     * @param \Microsoft\CodeAnalysis\ModuleMetadata $module Manifest module.
     * @return \Microsoft\CodeAnalysis\AssemblyMetadata
     */
    public static function Create($module) {}

    /**
     * Disposes all modules contained in the assembly.
     * @return void
     */
    public function Dispose() {}

}
