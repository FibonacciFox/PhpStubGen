<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.SerializationCallback
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Handles  serialization callback events.
 */
class SerializationCallback extends \System\MulticastDelegate
{
    /**
     * @param \System\Object $o
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @return void
     */
    public function Invoke($o, $context) {}

    /**
     * @param \System\Object $o
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($o, $context, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
