<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.ErrorEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides data for the Error event.
 */
class ErrorEventArgs extends \System\EventArgs
{
    /**
     * @var \System\Object
     * Gets the current object the error event is being raised against.
     */
    public $CurrentObject;

    /**
     * @var \Newtonsoft\Json\Serialization\ErrorContext
     * Gets the error context.
     */
    public $ErrorContext;

}
