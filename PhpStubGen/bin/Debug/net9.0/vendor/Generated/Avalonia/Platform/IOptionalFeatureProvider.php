<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IOptionalFeatureProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IOptionalFeatureProvider
{
    /**
     * Queries for an optional feature.
     * @param \System\Type $featureType Feature type.
     * @return \System\Object
     */
    public function TryGetFeature($featureType);

}
