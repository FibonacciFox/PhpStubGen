<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SourceReferenceResolver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Resolves references to source documents specified in the source.
 */
abstract class SourceReferenceResolver
{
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
     * Normalizes specified source path with respect to base file path.
     * @param string $path The source path to normalize. May be absolute or relative.
     * @param string $baseFilePath Path of the source file that contains the  (may also be relative), or null if not available.
     * @return string Normalized path, or null if  can't be normalized. The resulting path doesn't need to exist.
     */
    public function NormalizePath($path, $baseFilePath) {}

    /**
     * Resolves specified path with respect to base file path.
     * @param string $path The path to resolve. May be absolute or relative.
     * @param string $baseFilePath Path of the source file that contains the  (may also be relative), or null if not available.
     * @return string Normalized path, or null if the file can't be resolved.
     */
    public function ResolveReference($path, $baseFilePath) {}

    /**
     * Opens a  that allows reading the content of the specified file.
     * @param string $resolvedPath Path returned by .
     * @return \System\IO\Stream
     */
    public function OpenRead($resolvedPath) {}

    /**
     * Reads the contents of  and returns a .
     * @param string $resolvedPath Path returned by .
     * @return \Microsoft\CodeAnalysis\Text\SourceText
     */
    public function ReadText($resolvedPath) {}

}
