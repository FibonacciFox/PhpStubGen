<?php
declare(strict_types=1);

namespace System\Text\Json\Serialization\Metadata;

/**
 * Stub generated from .NET type System.Text.Json.Serialization.Metadata.DefaultJsonTypeInfoResolver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DefaultJsonTypeInfoResolver implements \System\Text\Json\Serialization\Metadata\IJsonTypeInfoResolver, \System\Text\Json\Serialization\Metadata\IBuiltInJsonTypeInfoResolver
{
    /**
     * @param \System\Type $type
     * @param \System\Text\Json\JsonSerializerOptions $options
     * @return \System\Text\Json\Serialization\Metadata\JsonTypeInfo
     */
    public function GetTypeInfo($type, $options) {}

    /**
     * @param \System\Text\Json\JsonSerializerOptions $options
     * @return bool
     */
    public function IsCompatibleWithOptions($options) {}

}
