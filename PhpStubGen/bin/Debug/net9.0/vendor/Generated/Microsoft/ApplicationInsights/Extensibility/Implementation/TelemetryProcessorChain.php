<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility\Implementation;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.Implementation.TelemetryProcessorChain
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the TelemetryProcessor chain. Clients should use TelemetryProcessorChainBuilder to construct this object.
 */
class TelemetryProcessorChain implements \System\IDisposable
{
    /**
     * Invokes the process method in the first telemetry processor.
     * @param \Microsoft\ApplicationInsights\Channel\ITelemetry $item
     * @return void
     */
    public function Process($item) {}

    /**
     * Releases resources used by the current instance of the  class.
     * @return void
     */
    public function Dispose() {}

}
