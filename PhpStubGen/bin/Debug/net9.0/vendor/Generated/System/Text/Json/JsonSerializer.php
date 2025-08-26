<?php
declare(strict_types=1);

namespace System\Text\Json;

/**
 * Stub generated from .NET type System.Text.Json.JsonSerializer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides functionality to serialize objects or value types to JSON and to deserialize JSON into objects or value types.
 */
abstract class JsonSerializer
{
    /**
     * @var bool
     */
    public static $IsReflectionEnabledByDefault;

    /**
     * @method \System\Object Deserialize(\System\Text\Json\JsonDocument $document, \System\Type $returnType, \System\Text\Json\JsonSerializerOptions $options)
     * @method \System\Object Deserialize(\System\Text\Json\JsonDocument $document, \System\Type $returnType, \System\Text\Json\Serialization\JsonSerializerContext $context)
     * @method \System\Object Deserialize(\System\Text\Json\JsonElement $element, \System\Type $returnType, \System\Text\Json\JsonSerializerOptions $options)
     * @method \System\Object Deserialize(\System\Text\Json\JsonElement $element, \System\Text\Json\Serialization\Metadata\JsonTypeInfo $jsonTypeInfo)
     * @method \System\Object Deserialize(\System\Text\Json\JsonElement $element, \System\Type $returnType, \System\Text\Json\Serialization\JsonSerializerContext $context)
     * @method \System\Object Deserialize(\System\Text\Json\Nodes\JsonNode $node, \System\Type $returnType, \System\Text\Json\JsonSerializerOptions $options)
     * @method \System\Object Deserialize(\System\Text\Json\Nodes\JsonNode $node, \System\Text\Json\Serialization\Metadata\JsonTypeInfo $jsonTypeInfo)
     * @method \System\Object Deserialize(\System\Text\Json\Nodes\JsonNode $node, \System\Type $returnType, \System\Text\Json\Serialization\JsonSerializerContext $context)
     * @method \System\Object Deserialize(\System\IO\Stream $utf8Json, \System\Type $returnType, \System\Text\Json\JsonSerializerOptions $options)
     * @method \System\Object Deserialize(\System\IO\Stream $utf8Json, \System\Text\Json\Serialization\Metadata\JsonTypeInfo $jsonTypeInfo)
     * @method \System\Object Deserialize(\System\IO\Stream $utf8Json, \System\Type $returnType, \System\Text\Json\Serialization\JsonSerializerContext $context)
     * @method \System\Object Deserialize(string $json, \System\Type $returnType, \System\Text\Json\JsonSerializerOptions $options)
     * @method \System\Object Deserialize(string $json, \System\Text\Json\Serialization\Metadata\JsonTypeInfo $jsonTypeInfo)
     * @method \System\Object Deserialize(string $json, \System\Type $returnType, \System\Text\Json\Serialization\JsonSerializerContext $context)
     * @method \System\Text\Json\JsonDocument SerializeToDocument(\System\Object $value, \System\Type $inputType, \System\Text\Json\JsonSerializerOptions $options)
     * @method \System\Text\Json\JsonDocument SerializeToDocument(\System\Object $value, \System\Type $inputType, \System\Text\Json\Serialization\JsonSerializerContext $context)
     * @method \System\Text\Json\JsonElement SerializeToElement(\System\Object $value, \System\Type $inputType, \System\Text\Json\JsonSerializerOptions $options)
     * @method \System\Text\Json\JsonElement SerializeToElement(\System\Object $value, \System\Type $inputType, \System\Text\Json\Serialization\JsonSerializerContext $context)
     * @method \System\Text\Json\Nodes\JsonNode SerializeToNode(\System\Object $value, \System\Type $inputType, \System\Text\Json\JsonSerializerOptions $options)
     * @method \System\Text\Json\Nodes\JsonNode SerializeToNode(\System\Object $value, \System\Type $inputType, \System\Text\Json\Serialization\JsonSerializerContext $context)
     * @method array SerializeToUtf8Bytes(\System\Object $value, \System\Type $inputType, \System\Text\Json\JsonSerializerOptions $options)
     * @method array SerializeToUtf8Bytes(\System\Object $value, \System\Type $inputType, \System\Text\Json\Serialization\JsonSerializerContext $context)
     * @method \System\Threading\Tasks\Task SerializeAsync(\System\IO\Stream $utf8Json, \System\Object $value, \System\Type $inputType, \System\Text\Json\JsonSerializerOptions $options, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SerializeAsync(\System\IO\Stream $utf8Json, \System\Object $value, \System\Type $inputType, \System\Text\Json\Serialization\JsonSerializerContext $context, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SerializeAsync(\System\IO\Pipelines\PipeWriter $utf8Json, \System\Object $value, \System\Text\Json\Serialization\Metadata\JsonTypeInfo $jsonTypeInfo, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SerializeAsync(\System\IO\Pipelines\PipeWriter $utf8Json, \System\Object $value, \System\Type $inputType, \System\Text\Json\Serialization\JsonSerializerContext $context, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task SerializeAsync(\System\IO\Pipelines\PipeWriter $utf8Json, \System\Object $value, \System\Type $inputType, \System\Text\Json\JsonSerializerOptions $options, \System\Threading\CancellationToken $cancellationToken)
     * @method void Serialize(\System\IO\Stream $utf8Json, \System\Object $value, \System\Type $inputType, \System\Text\Json\JsonSerializerOptions $options)
     * @method void Serialize(\System\IO\Stream $utf8Json, \System\Object $value, \System\Text\Json\Serialization\Metadata\JsonTypeInfo $jsonTypeInfo)
     * @method void Serialize(\System\IO\Stream $utf8Json, \System\Object $value, \System\Type $inputType, \System\Text\Json\Serialization\JsonSerializerContext $context)
     * @method string Serialize(\System\Object $value, \System\Type $inputType, \System\Text\Json\JsonSerializerOptions $options)
     * @method string Serialize(\System\Object $value, \System\Type $inputType, \System\Text\Json\Serialization\JsonSerializerContext $context)
     * @method void Serialize(\System\Text\Json\Utf8JsonWriter $writer, \System\Object $value, \System\Type $inputType, \System\Text\Json\JsonSerializerOptions $options)
     * @method void Serialize(\System\Text\Json\Utf8JsonWriter $writer, \System\Object $value, \System\Text\Json\Serialization\Metadata\JsonTypeInfo $jsonTypeInfo)
     * @method void Serialize(\System\Text\Json\Utf8JsonWriter $writer, \System\Object $value, \System\Type $inputType, \System\Text\Json\Serialization\JsonSerializerContext $context)
     */
    /**
     * @param \System\Text\Json\JsonDocument $document
     * @param \System\Text\Json\Serialization\Metadata\JsonTypeInfo $jsonTypeInfo
     * @return \System\Object
     */
    public static function Deserialize($document, $jsonTypeInfo) {}

    /**
     * @param \System\Object $value
     * @param \System\Text\Json\Serialization\Metadata\JsonTypeInfo $jsonTypeInfo
     * @return \System\Text\Json\JsonDocument
     */
    public static function SerializeToDocument($value, $jsonTypeInfo) {}

    /**
     * @param \System\Object $value
     * @param \System\Text\Json\Serialization\Metadata\JsonTypeInfo $jsonTypeInfo
     * @return \System\Text\Json\JsonElement
     */
    public static function SerializeToElement($value, $jsonTypeInfo) {}

    /**
     * @param \System\Object $value
     * @param \System\Text\Json\Serialization\Metadata\JsonTypeInfo $jsonTypeInfo
     * @return \System\Text\Json\Nodes\JsonNode
     */
    public static function SerializeToNode($value, $jsonTypeInfo) {}

    /**
     * @param \System\Object $value
     * @param \System\Text\Json\Serialization\Metadata\JsonTypeInfo $jsonTypeInfo
     * @return array
     */
    public static function SerializeToUtf8Bytes($value, $jsonTypeInfo) {}

    /**
     * @param \System\IO\Stream $utf8Json
     * @param \System\Object $value
     * @param \System\Text\Json\Serialization\Metadata\JsonTypeInfo $jsonTypeInfo
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \System\Threading\Tasks\Task
     */
    public static function SerializeAsync($utf8Json, $value, $jsonTypeInfo, $cancellationToken = null) {}

    /**
     * @param \System\Object $value
     * @param \System\Text\Json\Serialization\Metadata\JsonTypeInfo $jsonTypeInfo
     * @return string
     */
    public static function Serialize($value, $jsonTypeInfo) {}

}
