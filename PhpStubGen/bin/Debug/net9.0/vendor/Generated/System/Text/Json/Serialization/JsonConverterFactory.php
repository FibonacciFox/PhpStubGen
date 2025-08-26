<?php
declare(strict_types=1);

namespace System\Text\Json\Serialization;

/**
 * Stub generated from .NET type System.Text.Json.Serialization.JsonConverterFactory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Supports converting several types by using a factory pattern.
 */
abstract class JsonConverterFactory extends \System\Text\Json\Serialization\JsonConverter
{
    /**
     * @var \System\Type
     */
    public $Type;

    /**
     * Creates a converter for a specified type.
     * @param \System\Type $typeToConvert The type handled by the converter.
     * @param \System\Text\Json\JsonSerializerOptions $options The serialization options to use.
     * @return \System\Text\Json\Serialization\JsonConverter A converter for which  is compatible with .
     */
    public function CreateConverter($typeToConvert, $options) {}

}
