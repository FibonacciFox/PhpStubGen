<?php
declare(strict_types=1);

namespace Peachpie\Runtime\Reflection;

/**
 * Stub generated from .NET type Peachpie.Runtime.Reflection.MetadataResourceManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides access to resources embedded within the compiled assembly.
 */
abstract class MetadataResourceManager
{
    /**
     * Gets resource manager for assembly metadata (.source.metadata.resources).
     * @param \System\Reflection\Assembly $ass
     * @return \System\Resources\ResourceManager Gets the resource manager or null if there are no metadata.
     */
    public static function GetResourceManager($ass) {}

    /**
     * @param \System\Reflection\Assembly $assembly
     * @param string $symbolId
     * @return string
     */
    public static function GetMetadata($assembly, $symbolId) {}

}
