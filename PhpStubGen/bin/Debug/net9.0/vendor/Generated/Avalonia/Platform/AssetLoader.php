<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.AssetLoader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class AssetLoader
{
    /**
     * @method void InvalidateAssemblyCache(string $name)
     */
    /**
     * @param \System\Reflection\Assembly $assembly
     * @return void
     */
    public static function SetDefaultAssembly($assembly) {}

    /**
     * @param \System\Uri $uri
     * @param \System\Uri $baseUri
     * @return bool
     */
    public static function Exists($uri, $baseUri = null) {}

    /**
     * @param \System\Uri $uri
     * @param \System\Uri $baseUri
     * @return \System\IO\Stream
     */
    public static function Open($uri, $baseUri = null) {}

    /**
     * @param \System\Uri $uri
     * @param \System\Uri $baseUri
     * @return \System\Reflection\Assembly
     */
    public static function GetAssembly($uri, $baseUri = null) {}

    /**
     * @return void
     */
    public static function InvalidateAssemblyCache() {}

}
