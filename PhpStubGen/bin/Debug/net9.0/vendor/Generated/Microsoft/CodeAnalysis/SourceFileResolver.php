<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SourceFileResolver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Resolves references to source files specified in source code.
 */
class SourceFileResolver extends \Microsoft\CodeAnalysis\SourceReferenceResolver
{
    /**
     * @var \Microsoft\CodeAnalysis\SourceFileResolver
     */
    public static $Default;

    /**
     * @var string
     */
    public $BaseDirectory;

    /**
     * @method bool Equals(\Microsoft\CodeAnalysis\SourceFileResolver $other)
     */
    /**
     * @param string $path
     * @param string $baseFilePath
     * @return string
     */
    public function NormalizePath($path, $baseFilePath) {}

    /**
     * @param string $path
     * @param string $baseFilePath
     * @return string
     */
    public function ResolveReference($path, $baseFilePath) {}

    /**
     * @param string $resolvedPath
     * @return \System\IO\Stream
     */
    public function OpenRead($resolvedPath) {}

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
