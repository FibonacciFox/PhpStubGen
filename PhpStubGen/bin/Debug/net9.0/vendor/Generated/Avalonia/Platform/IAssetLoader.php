<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IAssetLoader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Loads assets compiled into the application binary.
 */
interface IAssetLoader
{
    /**
     * We need a way to override the default assembly selected by the host platform because right now it is selecting the wrong one for PCL based Apps. The AssetLoader needs a refactor cause right now it lives in 3+ platforms which can all be loaded on Windows.
     * @param \System\Reflection\Assembly $assembly
     * @return void
     */
    public function SetDefaultAssembly($assembly);

    /**
     * Checks if an asset with the specified URI exists.
     * @param \System\Uri $uri The URI.
     * @param \System\Uri $baseUri A base URI to use if  is relative.
     * @return bool True if the asset could be found; otherwise false.
     */
    public function Exists($uri, $baseUri = null);

    /**
     * Opens the asset with the requested URI.
     * @param \System\Uri $uri The URI.
     * @param \System\Uri $baseUri A base URI to use if  is relative.
     * @return \System\IO\Stream A stream containing the asset contents.
     */
    public function Open($uri, $baseUri = null);

    /**
     * Extracts assembly information from URI
     * @param \System\Uri $uri The URI.
     * @param \System\Uri $baseUri A base URI to use if  is relative.
     * @return \System\Reflection\Assembly Assembly associated with the Uri
     */
    public function GetAssembly($uri, $baseUri = null);

    /**
     * Removes all assemblies from the cache.
     * @return void
     */
    public function InvalidateAssemblyCache();

    /**
     * @method void InvalidateAssemblyCache(string $name)
     */
}
