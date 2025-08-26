<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.Features
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class is used to manage features.
 */
abstract class Features
{
    /**
     * Checks if a feature is available or not.
     * @param string $featureName The name of the feature.
     * @return \Microsoft\Build\Framework\FeatureStatus A feature status .
     */
    public static function CheckFeatureAvailability($featureName) {}

}
