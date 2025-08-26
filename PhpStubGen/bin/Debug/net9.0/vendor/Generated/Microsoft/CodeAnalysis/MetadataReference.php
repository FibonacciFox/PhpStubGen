<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.MetadataReference
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents metadata image reference.
 */
abstract class MetadataReference
{
    /**
     * @var \Microsoft\CodeAnalysis\MetadataReferenceProperties
     */
    public $Properties;

    /**
     * @var string
     * Path or name used in error messages to identity the reference.
     */
    public $Display;

    /**
     * @method \Microsoft\CodeAnalysis\MetadataReference CreateFromAssembly(\System\Reflection\Assembly $assembly, \Microsoft\CodeAnalysis\MetadataReferenceProperties $properties, \Microsoft\CodeAnalysis\DocumentationProvider $documentation)
     */
    /**
     * Returns an instance of the reference with specified interop types embedding.
     * @param bool $value The new value for .
     * @return \Microsoft\CodeAnalysis\MetadataReference
     */
    public function WithEmbedInteropTypes($value) {}

    /**
     * Returns an instance of the reference with specified properties, or this instance if properties haven't changed.
     * @param \Microsoft\CodeAnalysis\MetadataReferenceProperties $properties The new properties for the reference.
     * @return \Microsoft\CodeAnalysis\MetadataReference
     */
    public function WithProperties($properties) {}

    /**
     * Creates a reference to a single-module assembly or a stand-alone module from data in specified stream. Reads the content of the stream into memory and closes the stream upon return.
     * @param \System\IO\Stream $peStream Assembly image.
     * @param \Microsoft\CodeAnalysis\MetadataReferenceProperties $properties Reference properties (extern aliases, type embedding, ).
     * @param \Microsoft\CodeAnalysis\DocumentationProvider $documentation Provides XML documentation for symbol found in the reference.
     * @param string $filePath Optional path that describes the location of the metadata. The file doesn't need to exist on disk. The path is opaque to the compiler.
     * @return \Microsoft\CodeAnalysis\PortableExecutableReference
     */
    public static function CreateFromStream($peStream, $properties = null, $documentation = null, $filePath = null) {}

    /**
     * Creates a reference to an assembly or standalone module stored in a file. Reads the content of the file into memory.
     * @param string $path Path to the assembly file.
     * @param \Microsoft\CodeAnalysis\MetadataReferenceProperties $properties Reference properties (extern aliases, type embedding, ).
     * @param \Microsoft\CodeAnalysis\DocumentationProvider $documentation Provides XML documentation for symbol found in the reference.
     * @return \Microsoft\CodeAnalysis\PortableExecutableReference
     */
    public static function CreateFromFile($path, $properties = null, $documentation = null) {}

    /**
     * Creates a reference to a loaded assembly.
     * @param \System\Reflection\Assembly $assembly Path to the module file.
     * @return \Microsoft\CodeAnalysis\MetadataReference
     */
    public static function CreateFromAssembly($assembly) {}

}
