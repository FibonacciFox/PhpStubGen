<?php
declare(strict_types=1);

namespace System\Diagnostics;

/**
 * Stub generated from .NET type System.Diagnostics.DistributedContextPropagator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DistributedContextPropagator
{
    /**
     * @var \System\Diagnostics\DistributedContextPropagator
     */
    public static $Current;

    /**
     * @param \System\Diagnostics\Activity $activity
     * @param \System\Object $carrier
     * @param \System\Diagnostics\DistributedContextPropagator\PropagatorSetterCallback $setter
     * @return void
     */
    public function Inject($activity, $carrier, $setter) {}

    /**
     * @return \System\Diagnostics\DistributedContextPropagator
     */
    public static function CreateDefaultPropagator() {}

    /**
     * @return \System\Diagnostics\DistributedContextPropagator
     */
    public static function CreatePassThroughPropagator() {}

    /**
     * @return \System\Diagnostics\DistributedContextPropagator
     */
    public static function CreateNoOutputPropagator() {}

}
