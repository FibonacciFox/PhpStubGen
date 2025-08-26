<?php
declare(strict_types=1);

namespace System\Diagnostics\Metrics;

/**
 * Stub generated from .NET type System.Diagnostics.Metrics.MeterListener
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MeterListener implements \System\IDisposable
{
    /**
     * @param \System\Diagnostics\Metrics\Instrument $instrument
     * @param \System\Object $state
     * @return void
     */
    public function EnableMeasurementEvents($instrument, $state = null) {}

    /**
     * @param \System\Diagnostics\Metrics\Instrument $instrument
     * @return \System\Object
     */
    public function DisableMeasurementEvents($instrument) {}

    /**
     * @return void
     */
    public function Start() {}

    /**
     * @return void
     */
    public function RecordObservableInstruments() {}

    /**
     * @return void
     */
    public function Dispose() {}

}
