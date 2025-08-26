<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.MetadataReferenceResolver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Resolves references to metadata specified in the source (#r directives).
 */
abstract class MetadataReferenceResolver
{
    /**
     * @var bool
     * True to instruct the compiler to invoke  for each assembly reference that doesn't match any of the assemblies explicitly referenced by the  (via , or #r directives.
     */
    public $ResolveMissingAssemblies;

    /**
     * @param \System\Object $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * Resolves a missing assembly reference.
     * @param \Microsoft\CodeAnalysis\MetadataReference $definition The metadata definition (assembly or module) that declares assembly reference  in its list of dependencies.
     * @param \Microsoft\CodeAnalysis\AssemblyIdentity $referenceIdentity Identity of the assembly reference that couldn't be resolved against metadata references explicitly specified to in the compilation.
     * @return \Microsoft\CodeAnalysis\PortableExecutableReference Resolved reference or null if the identity can't be resolved.
     */
    public function ResolveMissingAssembly($definition, $referenceIdentity) {}

}
