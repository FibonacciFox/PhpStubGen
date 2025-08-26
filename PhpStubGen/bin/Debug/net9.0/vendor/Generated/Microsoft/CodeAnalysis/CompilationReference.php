<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.CompilationReference
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Reference to another C# or VB compilation.
 */
abstract class CompilationReference extends \Microsoft\CodeAnalysis\MetadataReference
{
    /**
     * @var \Microsoft\CodeAnalysis\Compilation
     */
    public $Compilation;

    /**
     * @var string
     */
    public $Display;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Returns an instance of the reference with specified interop types embedding.
     * @param bool $value The new value for .
     * @return \Microsoft\CodeAnalysis\CompilationReference
     */
    public function WithEmbedInteropTypes($value) {}

    /**
     * Returns an instance of the reference with specified properties, or this instance if properties haven't changed.
     * @param \Microsoft\CodeAnalysis\MetadataReferenceProperties $properties The new properties for the reference.
     * @return \Microsoft\CodeAnalysis\CompilationReference
     */
    public function WithProperties($properties) {}

    /**
     * @param \Microsoft\CodeAnalysis\CompilationReference $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
