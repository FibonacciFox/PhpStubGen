<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.XmlFileResolver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Resolves references to XML files specified in the source.
 */
class XmlFileResolver extends \Microsoft\CodeAnalysis\XmlReferenceResolver
{
    /**
     * @var \Microsoft\CodeAnalysis\XmlFileResolver
     */
    public static $Default;

    /**
     * @var string
     */
    public $BaseDirectory;

    /**
     * Resolves XML document file path.
     * @param string $path Value of the "file" attribute of an <include> documentation comment element.
     * @param string $baseFilePath Path of the source file () or XML document that contains the . If not null used as a base path of , if  is relative. If  is relative  is used as the base path of .
     * @return string Normalized XML document file path or null if not found.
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
