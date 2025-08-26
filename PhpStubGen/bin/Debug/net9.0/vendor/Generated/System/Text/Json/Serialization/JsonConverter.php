<?php
declare(strict_types=1);

namespace System\Text\Json\Serialization;

/**
 * Stub generated from .NET type System.Text.Json.Serialization.JsonConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Converts an object or value to or from JSON.
 */
abstract class JsonConverter
{
    /**
     * @var \System\Type
     */
    public $Type;

    /**
     * When overridden in a derived class, determines whether the converter instance can convert the specified object type.
     * @param \System\Type $typeToConvert The type of the object to check whether it can be converted by this converter instance.
     * @return bool if the instance can convert the specified object type; otherwise, .
     */
    public function CanConvert($typeToConvert) {}

}
