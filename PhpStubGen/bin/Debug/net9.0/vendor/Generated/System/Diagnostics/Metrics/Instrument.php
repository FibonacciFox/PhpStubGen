<?php
declare(strict_types=1);

namespace System\Diagnostics\Metrics;

/**
 * Stub generated from .NET type System.Diagnostics.Metrics.Instrument
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Instrument
{
    /**
     * @var \System\Diagnostics\Metrics\Meter
     */
    public $Meter;

    /**
     * @var string
     */
    public $Name;

    /**
     * @var string
     */
    public $Description;

    /**
     * @var string
     */
    public $Unit;

    /**
     * @var bool
     */
    public $Enabled;

    /**
     * @var bool
     */
    public $IsObservable;

}
