<?php
declare(strict_types=1);

namespace System\Text\Json;

/**
 * Stub generated from .NET type System.Text.Json.JsonSerializerOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides options to be used with .
 */
class JsonSerializerOptions
{
    /**
     * @var \System\Text\Json\JsonSerializerOptions
     */
    public static $Default;

    /**
     * @var \System\Text\Json\JsonSerializerOptions
     */
    public static $Web;

    /**
     * @var \System\Text\Json\Serialization\Metadata\IJsonTypeInfoResolver
     */
    public $TypeInfoResolver;

    /**
     * @var bool
     */
    public $AllowOutOfOrderMetadataProperties;

    /**
     * @var bool
     * Get or sets a value that indicates whether an extra comma at the end of a list of JSON values in an object or array is allowed (and ignored) within the JSON payload being deserialized.
     */
    public $AllowTrailingCommas;

    /**
     * @var int
     * Gets or sets the default buffer size, in bytes, to use when creating temporary buffers.
     */
    public $DefaultBufferSize;

    /**
     * @var \System\Text\Encodings\Web\JavaScriptEncoder
     * Gets or sets the encoder to use when escaping strings, or  to use the default encoder.
     */
    public $Encoder;

    /**
     * @var \System\Text\Json\JsonNamingPolicy
     * Gets or sets the policy used to convert a  key's name to another format, such as camel-casing.
     */
    public $DictionaryKeyPolicy;

    /**
     * @var bool
     * Gets or sets a value that determines whether  values are ignored during serialization and deserialization. The default value is .
     */
    public $IgnoreNullValues;

    /**
     * @var \System\Text\Json\Serialization\JsonIgnoreCondition
     */
    public $DefaultIgnoreCondition;

    /**
     * @var \System\Text\Json\Serialization\JsonNumberHandling
     */
    public $NumberHandling;

    /**
     * @var \System\Text\Json\Serialization\JsonObjectCreationHandling
     */
    public $PreferredObjectCreationHandling;

    /**
     * @var bool
     * Gets a value that determines whether read-only properties are ignored during serialization. The default value is .
     */
    public $IgnoreReadOnlyProperties;

    /**
     * @var bool
     */
    public $IgnoreReadOnlyFields;

    /**
     * @var bool
     */
    public $IncludeFields;

    /**
     * @var int
     * Gets or sets the maximum depth allowed when serializing or deserializing JSON, with the default value of 0 indicating a maximum depth of 64.
     */
    public $MaxDepth;

    /**
     * @var \System\Text\Json\JsonNamingPolicy
     * Gets or sets a value that specifies the policy used to convert a property's name on an object to another format, such as camel-casing, or  to leave property names unchanged.
     */
    public $PropertyNamingPolicy;

    /**
     * @var bool
     * Gets or sets a value that determines whether a property's name uses a case-insensitive comparison during deserialization. The default value is .
     */
    public $PropertyNameCaseInsensitive;

    /**
     * @var \System\Text\Json\JsonCommentHandling
     * Gets or sets a value that defines how comments are handled during deserialization.
     */
    public $ReadCommentHandling;

    /**
     * @var \System\Text\Json\Serialization\JsonUnknownTypeHandling
     */
    public $UnknownTypeHandling;

    /**
     * @var \System\Text\Json\Serialization\JsonUnmappedMemberHandling
     */
    public $UnmappedMemberHandling;

    /**
     * @var bool
     * Gets or sets a value that defines whether JSON should use pretty printing. By default, JSON is serialized without any extra white space.
     */
    public $WriteIndented;

    /**
     * @var \System\Char
     */
    public $IndentCharacter;

    /**
     * @var int
     */
    public $IndentSize;

    /**
     * @var \System\Text\Json\Serialization\ReferenceHandler
     */
    public $ReferenceHandler;

    /**
     * @var string
     */
    public $NewLine;

    /**
     * @var bool
     */
    public $RespectNullableAnnotations;

    /**
     * @var bool
     */
    public $RespectRequiredConstructorParameters;

    /**
     * @var bool
     */
    public $IsReadOnly;

    /**
     * @method void MakeReadOnly(bool $populateMissingResolver)
     */
    /**
     * @param \System\Type $type
     * @return \System\Text\Json\Serialization\Metadata\JsonTypeInfo
     */
    public function GetTypeInfo($type) {}

    /**
     * Returns the converter for the specified type.
     * @param \System\Type $typeToConvert The type to return a converter for.
     * @return \System\Text\Json\Serialization\JsonConverter The first converter that supports the given type, or  if there is no converter.
     */
    public function GetConverter($typeToConvert) {}

    /**
     * @return void
     */
    public function MakeReadOnly() {}

}
