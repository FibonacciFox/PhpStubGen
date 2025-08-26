<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.IAnalyzerAssemblyLoader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Handles loading analyzer assemblies and their dependencies.  Before an analyzer assembly is loaded with , its location and the location of all of its dependencies must first be specified by calls to .
 */
interface IAnalyzerAssemblyLoader
{
    /**
     * Given the full path to an assembly on disk, loads and returns the corresponding  object.
     * @param string $fullPath
     * @return \System\Reflection\Assembly
     */
    public function LoadFromPath($fullPath);

    /**
     * Adds a file to consider when loading an analyzer or its dependencies.
     * @param string $fullPath
     * @return void
     */
    public function AddDependencyLocation($fullPath);

}
