<?php
declare(strict_types=1);

namespace System\Text\Json\Serialization;

/**
 * Stub generated from .NET type System.Text.Json.Serialization.JsonStringEnumConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Converts enumeration values to and from strings.
 */
class JsonStringEnumConverter extends \System\Text\Json\Serialization\JsonConverterFactory
{
    /**
     * Determines whether the specified type can be converted to an enum.
     * @param \System\Type $typeToConvert The type to be checked.
     * @return bool if the type can be converted; otherwise, .
     */
    public function CanConvert($typeToConvert) {}

    /**
     * Creates a converter for the specified type.
     * @param \System\Type $typeToConvert The type handled by the converter.
     * @param \System\Text\Json\JsonSerializerOptions $options The serialization options to use.
     * @return \System\Text\Json\Serialization\JsonConverter A converter for which  is compatible with .
     */
    public function CreateConverter($typeToConvert, $options) {}

}
