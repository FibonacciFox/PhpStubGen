<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.MetadataReferenceProperties
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Information about a metadata reference.
 */
class MetadataReferenceProperties extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\MetadataReferenceProperties
     * Default properties for a module reference.
     */
    public static $Module;

    /**
     * @var \Microsoft\CodeAnalysis\MetadataReferenceProperties
     * Default properties for an assembly reference.
     */
    public static $Assembly;

    /**
     * @var \Microsoft\CodeAnalysis\MetadataImageKind
     * The image kind (assembly or module) the reference refers to.
     */
    public $Kind;

    /**
     * @var string
     * Alias that represents a global declaration space.
     */
    public static $GlobalAlias;

    /**
     * @var bool
     * True if interop types defined in the referenced metadata should be embedded into the compilation referencing the metadata.
     */
    public $EmbedInteropTypes;

    /**
     * @method bool Equals(\Microsoft\CodeAnalysis\MetadataReferenceProperties $other)
     */
    /**
     * Returns  with  set to specified value.
     * @param bool $embedInteropTypes
     * @return \Microsoft\CodeAnalysis\MetadataReferenceProperties
     */
    public function WithEmbedInteropTypes($embedInteropTypes) {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
