<?php
declare(strict_types=1);

namespace System\Text\Json\Serialization\Metadata;

/**
 * Stub generated from .NET type System.Text.Json.Serialization.Metadata.JsonPropertyInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class JsonPropertyInfo
{
    /**
     * @var \System\Text\Json\Serialization\JsonConverter
     */
    public $CustomConverter;

    /**
     * @var \System\Reflection\ICustomAttributeProvider
     */
    public $AttributeProvider;

    /**
     * @var bool
     */
    public $IsGetNullable;

    /**
     * @var bool
     */
    public $IsSetNullable;

    /**
     * @var bool
     */
    public $IsExtensionData;

    /**
     * @var bool
     */
    public $IsRequired;

    /**
     * @var \System\Text\Json\Serialization\Metadata\JsonParameterInfo
     */
    public $AssociatedParameter;

    /**
     * @var \System\Type
     */
    public $DeclaringType;

    /**
     * @var \System\Type
     */
    public $PropertyType;

    /**
     * @var string
     */
    public $Name;

    /**
     * @var \System\Text\Json\JsonSerializerOptions
     */
    public $Options;

    /**
     * @var int
     */
    public $Order;

}
