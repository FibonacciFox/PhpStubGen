<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.ModuleMetadata
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an immutable snapshot of module CLI metadata.
 */
class ModuleMetadata extends \Microsoft\CodeAnalysis\Metadata
{
    /**
     * @var bool
     * True if the module has been disposed.
     */
    public $IsDisposed;

    /**
     * @var string
     * Name of the module.
     */
    public $Name;

    /**
     * @var \Microsoft\CodeAnalysis\MetadataImageKind
     * Returns the  for this instance.
     */
    public $Kind;

    /**
     * @method \Microsoft\CodeAnalysis\ModuleMetadata CreateFromStream(\System\IO\Stream $peStream, \System\Reflection\PortableExecutable\PEStreamOptions $options)
     */
    /**
     * Create metadata module from a raw memory pointer to metadata directory of a PE image or .cormeta section of an object file. Only manifest modules are currently supported.
     * @param \System\IntPtr $metadata Pointer to the start of metadata block.
     * @param int $size The size of the metadata block.
     * @return \Microsoft\CodeAnalysis\ModuleMetadata
     */
    public static function CreateFromMetadata($metadata, $size) {}

    /**
     * Create metadata module from a raw memory pointer to a PE image or an object file.
     * @param \System\IntPtr $peImage Pointer to the DOS header ("MZ") of a portable executable image.
     * @param int $size The size of the image pointed to by .
     * @return \Microsoft\CodeAnalysis\ModuleMetadata
     */
    public static function CreateFromImage($peImage, $size) {}

    /**
     * Create metadata module from a stream.
     * @param \System\IO\Stream $peStream Stream containing portable executable image. Position zero should contain the first byte of the DOS header ("MZ").
     * @param bool $leaveOpen False to close the stream upon disposal of the metadata (the responsibility for disposal of the stream is transferred upon entry of the constructor unless the arguments given are invalid).
     * @return \Microsoft\CodeAnalysis\ModuleMetadata
     */
    public static function CreateFromStream($peStream, $leaveOpen = null) {}

    /**
     * Creates metadata module from a file containing a portable executable image.
     * @param string $path File path.
     * @return \Microsoft\CodeAnalysis\ModuleMetadata
     */
    public static function CreateFromFile($path) {}

    /**
     * Frees memory and handles allocated for the module.
     * @return void
     */
    public function Dispose() {}

    /**
     * Version of the module content.
     * @return \System\Guid
     */
    public function GetModuleVersionId() {}

    /**
     * Returns the metadata reader.
     * @return \System\Reflection\Metadata\MetadataReader
     */
    public function GetMetadataReader() {}

    /**
     * Creates a reference to the module metadata.
     * @param \Microsoft\CodeAnalysis\DocumentationProvider $documentation Provider of XML documentation comments for the metadata symbols contained in the module.
     * @param string $filePath Path describing the location of the metadata, or null if the metadata have no location.
     * @param string $display Display string used in error messages to identity the reference.
     * @return \Microsoft\CodeAnalysis\PortableExecutableReference A reference to the module metadata.
     */
    public function GetReference($documentation = null, $filePath = null, $display = null) {}

}
