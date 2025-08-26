<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.StandardAssetLoader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Loads assets compiled into the application binary.
 */
class StandardAssetLoader implements \Avalonia\Platform\IAssetLoader
{
    /**
     * @method void InvalidateAssemblyCache(string $name)
     */
    /**
     * Sets the default assembly from which to load assets for which no assembly is specified.
     * @param \System\Reflection\Assembly $assembly The default assembly.
     * @return void
     */
    public function SetDefaultAssembly($assembly) {}

    /**
     * Checks if an asset with the specified URI exists.
     * @param \System\Uri $uri The URI.
     * @param \System\Uri $baseUri A base URI to use if  is relative.
     * @return bool True if the asset could be found; otherwise false.
     */
    public function Exists($uri, $baseUri = null) {}

    /**
     * Opens the asset with the requested URI.
     * @param \System\Uri $uri The URI.
     * @param \System\Uri $baseUri A base URI to use if  is relative.
     * @return \System\IO\Stream A stream containing the asset contents.
     */
    public function Open($uri, $baseUri = null) {}

    /**
     * @param \System\Uri $uri
     * @param \System\Uri $baseUri
     * @return \System\Reflection\Assembly
     */
    public function GetAssembly($uri, $baseUri) {}

    /**
     * @return void
     */
    public function InvalidateAssemblyCache() {}

    /**
     * @return void
     */
    public static function RegisterResUriParsers() {}

}
