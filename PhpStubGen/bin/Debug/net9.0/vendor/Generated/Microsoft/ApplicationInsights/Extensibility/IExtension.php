<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.IExtension
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Interface for defining strongly typed extensions to telemetry types.
 */
interface IExtension extends \Microsoft\ApplicationInsights\Extensibility\ISerializableWithWriter
{
    /**
     * Deep clones the members of the class.
     * @return \Microsoft\ApplicationInsights\Extensibility\IExtension
     */
    public function DeepClone();

}
