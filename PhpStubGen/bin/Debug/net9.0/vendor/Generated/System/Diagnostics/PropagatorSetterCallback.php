<?php
declare(strict_types=1);

namespace System\Diagnostics;

/**
 * Stub generated from .NET type System.Diagnostics.DistributedContextPropagator.PropagatorSetterCallback
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PropagatorSetterCallback extends \System\MulticastDelegate
{
    /**
     * @param \System\Object $carrier
     * @param string $fieldName
     * @param string $fieldValue
     * @return void
     */
    public function Invoke($carrier, $fieldName, $fieldValue) {}

    /**
     * @param \System\Object $carrier
     * @param string $fieldName
     * @param string $fieldValue
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($carrier, $fieldName, $fieldValue, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
