<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.XmlReferenceResolver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Resolves references to XML documents specified in source code.
 */
abstract class XmlReferenceResolver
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
     * Resolves specified XML reference with respect to base file path.
     * @param string $path The reference path to resolve. May be absolute or relative path.
     * @param string $baseFilePath Path of the source file that contains the  (may also be relative), or null if not available.
     * @return string Path to the XML artifact, or null if the file can't be resolved.
     */
    public function ResolveReference($path, $baseFilePath) {}

    /**
     * Opens a  that allows reading the content of the specified file.
     * @param string $resolvedPath Path returned by .
     * @return \System\IO\Stream
     */
    public function OpenRead($resolvedPath) {}

}
