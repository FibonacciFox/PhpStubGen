<?php
declare(strict_types=1);

namespace System\Text\Json\Serialization;

/**
 * Stub generated from .NET type System.Text.Json.Serialization.JsonSerializerContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class JsonSerializerContext implements \System\Text\Json\Serialization\Metadata\IJsonTypeInfoResolver, \System\Text\Json\Serialization\Metadata\IBuiltInJsonTypeInfoResolver
{
    /**
     * @var \System\Text\Json\JsonSerializerOptions
     */
    public $Options;

    /**
     * @param \System\Type $type
     * @return \System\Text\Json\Serialization\Metadata\JsonTypeInfo
     */
    public function GetTypeInfo($type) {}

    /**
     * @param \System\Text\Json\JsonSerializerOptions $options
     * @return bool
     */
    public function IsCompatibleWithOptions($options) {}

}
