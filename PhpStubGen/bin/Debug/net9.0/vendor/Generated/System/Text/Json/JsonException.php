<?php
declare(strict_types=1);

namespace System\Text\Json;

/**
 * Stub generated from .NET type System.Text.Json.JsonException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a custom exception object that is thrown when invalid JSON text is encountered, when the defined maximum depth is passed, or the JSON text is not compatible with the type of a property on an object.
 */
class JsonException extends \System\Exception
{
    /**
     * @var string
     * Gets The path within the JSON where the exception was encountered.
     */
    public $Path;

    /**
     * @var string
     * Gets a message that describes the current exception.
     */
    public $Message;

    /**
     * Sets the  with information about the exception.
     * @param \System\Runtime\Serialization\SerializationInfo $info The serialized object data about the exception being thrown.
     * @param \System\Runtime\Serialization\StreamingContext $context An object that contains contextual information about the source or destination.
     * @return void
     */
    public function GetObjectData($info, $context) {}

}
