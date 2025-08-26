<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.SerializationErrorCallback
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Handles  serialization error callback events.
 */
class SerializationErrorCallback extends \System\MulticastDelegate
{
    /**
     * @param \System\Object $o
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @param \Newtonsoft\Json\Serialization\ErrorContext $errorContext
     * @return void
     */
    public function Invoke($o, $context, $errorContext) {}

    /**
     * @param \System\Object $o
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @param \Newtonsoft\Json\Serialization\ErrorContext $errorContext
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($o, $context, $errorContext, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
