<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.IConfigurationModule
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an interface that can register image encoders, decoders and image format detectors.
 */
interface IConfigurationModule
{
    /**
     * Called when loaded into a configuration object so the module can register items into the configuration.
     * @param \SixLabors\ImageSharp\Configuration $configuration The configuration that will retain the encoders, decodes and mime type detectors.
     * @return void
     */
    public function Configure($configuration);

}
