<?php
declare(strict_types=1);

namespace System\Text\Json\Nodes;

/**
 * Stub generated from .NET type System.Text.Json.Nodes.JsonObject
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class JsonObject extends \System\Text\Json\Nodes\JsonNode
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @method void SetAt(int $index, string $propertyName, \System\Text\Json\Nodes\JsonNode $value)
     */
    /**
     * @param \System\Text\Json\Utf8JsonWriter $writer
     * @param \System\Text\Json\JsonSerializerOptions $options
     * @return void
     */
    public function WriteTo($writer, $options = null) {}

    /**
     * @param string $propertyName
     * @param \System\Text\Json\Nodes\JsonNode $value
     * @return void
     */
    public function Add($propertyName, $value) {}

    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @param string $propertyName
     * @return bool
     */
    public function ContainsKey($propertyName) {}

    /**
     * @param string $propertyName
     * @return bool
     */
    public function Remove($propertyName) {}

    /**
     * @param int $index
     * @param \System\Text\Json\Nodes\JsonNode $value
     * @return void
     */
    public function SetAt($index, $value) {}

    /**
     * @param string $propertyName
     * @return int
     */
    public function IndexOf($propertyName) {}

    /**
     * @param int $index
     * @param string $propertyName
     * @param \System\Text\Json\Nodes\JsonNode $value
     * @return void
     */
    public function Insert($index, $propertyName, $value) {}

    /**
     * @param int $index
     * @return void
     */
    public function RemoveAt($index) {}

}
