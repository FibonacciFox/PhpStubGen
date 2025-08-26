<?php
declare(strict_types=1);

namespace System\Text\Json\Serialization;

/**
 * Stub generated from .NET type System.Text.Json.Serialization.JsonConverterAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * When placed on a property or type, specifies the converter type to use.
 */
class JsonConverterAttribute extends \System\Text\Json\Serialization\JsonAttribute
{
    /**
     * @var \System\Type
     * Gets the type of the , or  if it was created without a type.
     */
    public $ConverterType;

    /**
     * When overridden in a derived class and  is , allows the derived class to create a  in order to pass additional state.
     * @param \System\Type $typeToConvert The type of the converter.
     * @return \System\Text\Json\Serialization\JsonConverter The custom converter.
     */
    public function CreateConverter($typeToConvert) {}

}
