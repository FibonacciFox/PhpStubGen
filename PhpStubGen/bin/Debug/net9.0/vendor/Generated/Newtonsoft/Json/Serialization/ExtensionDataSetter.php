<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.ExtensionDataSetter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Sets extension data for an object during deserialization.
 */
class ExtensionDataSetter extends \System\MulticastDelegate
{
    /**
     * @param \System\Object $o
     * @param string $key
     * @param \System\Object $value
     * @return void
     */
    public function Invoke($o, $key, $value) {}

    /**
     * @param \System\Object $o
     * @param string $key
     * @param \System\Object $value
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($o, $key, $value, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
