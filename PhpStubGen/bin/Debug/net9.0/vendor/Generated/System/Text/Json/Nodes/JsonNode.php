<?php
declare(strict_types=1);

namespace System\Text\Json\Nodes;

/**
 * Stub generated from .NET type System.Text.Json.Nodes.JsonNode
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class JsonNode
{
    /**
     * @var \System\Text\Json\Nodes\JsonNode
     */
    public $Parent;

    /**
     * @var \System\Text\Json\Nodes\JsonNode
     */
    public $Root;

    /**
     * @return \System\Text\Json\Nodes\JsonArray
     */
    public function AsArray() {}

    /**
     * @return \System\Text\Json\Nodes\JsonObject
     */
    public function AsObject() {}

    /**
     * @return \System\Text\Json\Nodes\JsonValue
     */
    public function AsValue() {}

    /**
     * @return string
     */
    public function GetPath() {}

    /**
     * @return \System\Text\Json\Nodes\JsonNode
     */
    public function DeepClone() {}

    /**
     * @return \System\Text\Json\JsonValueKind
     */
    public function GetValueKind() {}

    /**
     * @return string
     */
    public function GetPropertyName() {}

    /**
     * @return int
     */
    public function GetElementIndex() {}

    /**
     * @param \System\Text\Json\Nodes\JsonNode $node1
     * @param \System\Text\Json\Nodes\JsonNode $node2
     * @return bool
     */
    public static function DeepEquals($node1, $node2) {}

    /**
     * @param \System\Text\Json\JsonSerializerOptions $options
     * @return string
     */
    public function ToJsonString($options = null) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \System\Text\Json\Utf8JsonWriter $writer
     * @param \System\Text\Json\JsonSerializerOptions $options
     * @return void
     */
    public function WriteTo($writer, $options = null) {}

}
