<?php
declare(strict_types=1);

namespace System\Text\Json\Serialization\Metadata;

/**
 * Stub generated from .NET type System.Text.Json.Serialization.Metadata.JsonTypeInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class JsonTypeInfo
{
    /**
     * @var \System\Type
     */
    public $ElementType;

    /**
     * @var \System\Type
     */
    public $KeyType;

    /**
     * @var \System\Text\Json\Serialization\Metadata\JsonPolymorphismOptions
     */
    public $PolymorphismOptions;

    /**
     * @var bool
     */
    public $IsReadOnly;

    /**
     * @var \System\Text\Json\JsonSerializerOptions
     */
    public $Options;

    /**
     * @var \System\Type
     */
    public $Type;

    /**
     * @var \System\Text\Json\Serialization\JsonConverter
     */
    public $Converter;

    /**
     * @var \System\Text\Json\Serialization\Metadata\JsonTypeInfoKind
     */
    public $Kind;

    /**
     * @var \System\Text\Json\Serialization\Metadata\IJsonTypeInfoResolver
     */
    public $OriginatingResolver;

    /**
     * @var \System\Reflection\ICustomAttributeProvider
     */
    public $ConstructorAttributeProvider;

    /**
     * @return void
     */
    public function MakeReadOnly() {}

    /**
     * @param \System\Type $type
     * @param \System\Text\Json\JsonSerializerOptions $options
     * @return \System\Text\Json\Serialization\Metadata\JsonTypeInfo
     */
    public static function CreateJsonTypeInfo($type, $options) {}

    /**
     * @param \System\Type $propertyType
     * @param string $name
     * @return \System\Text\Json\Serialization\Metadata\JsonPropertyInfo
     */
    public function CreateJsonPropertyInfo($propertyType, $name) {}

}
