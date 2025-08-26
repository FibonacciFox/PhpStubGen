<?php
declare(strict_types=1);

namespace System\Diagnostics\Metrics;

/**
 * Stub generated from .NET type System.Diagnostics.Metrics.IMeterFactory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IMeterFactory extends \System\IDisposable
{
    /**
     * @param \System\Diagnostics\Metrics\MeterOptions $options
     * @return \System\Diagnostics\Metrics\Meter
     */
    public function Create($options);

}
