<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.PortableExecutableReference
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Reference to metadata stored in the standard ECMA-335 metadata format.
 */
abstract class PortableExecutableReference extends \Microsoft\CodeAnalysis\MetadataReference
{
    /**
     * @var string
     * Display string used in error messages to identity the reference.
     */
    public $Display;

    /**
     * @var string
     * Path describing the location of the metadata, or null if the metadata have no location.
     */
    public $FilePath;

    /**
     * Returns an instance of the reference with specified interop types embedding.
     * @param bool $value The new value for .
     * @return \Microsoft\CodeAnalysis\PortableExecutableReference
     */
    public function WithEmbedInteropTypes($value) {}

    /**
     * Returns an instance of the reference with specified properties, or this instance if properties haven't changed.
     * @param \Microsoft\CodeAnalysis\MetadataReferenceProperties $properties The new properties for the reference.
     * @return \Microsoft\CodeAnalysis\PortableExecutableReference
     */
    public function WithProperties($properties) {}

    /**
     * Returns a copy of the  object this contains.  This copy does not need to be d.
     * @return \Microsoft\CodeAnalysis\Metadata
     */
    public function GetMetadata() {}

    /**
     * Returns the  for this reference's . This will be equivalent to calling ., but can be done more efficiently.
     * @return \Microsoft\CodeAnalysis\MetadataId
     */
    public function GetMetadataId() {}

}
