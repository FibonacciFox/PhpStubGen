<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Schema;

/**
 * Stub generated from .NET type Newtonsoft.Json.Schema.ValidationEventHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the callback method that will handle JSON schema validation events and the .  JSON Schema validation has been moved to its own package. See https://www.newtonsoft.com/jsonschema for more details.
 */
class ValidationEventHandler extends \System\MulticastDelegate
{
    /**
     * @param \System\Object $sender
     * @param \Newtonsoft\Json\Schema\ValidationEventArgs $e
     * @return void
     */
    public function Invoke($sender, $e) {}

    /**
     * @param \System\Object $sender
     * @param \Newtonsoft\Json\Schema\ValidationEventArgs $e
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($sender, $e, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
