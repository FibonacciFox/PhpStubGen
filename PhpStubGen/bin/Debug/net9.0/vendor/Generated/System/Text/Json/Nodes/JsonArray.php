<?php
declare(strict_types=1);

namespace System\Text\Json\Nodes;

/**
 * Stub generated from .NET type System.Text.Json.Nodes.JsonArray
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class JsonArray extends \System\Text\Json\Nodes\JsonNode
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @param \System\Text\Json\Utf8JsonWriter $writer
     * @param \System\Text\Json\JsonSerializerOptions $options
     * @return void
     */
    public function WriteTo($writer, $options = null) {}

    /**
     * @param \System\Text\Json\Nodes\JsonNode $item
     * @return void
     */
    public function Add($item) {}

    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @param \System\Text\Json\Nodes\JsonNode $item
     * @return bool
     */
    public function Contains($item) {}

    /**
     * @param \System\Text\Json\Nodes\JsonNode $item
     * @return int
     */
    public function IndexOf($item) {}

    /**
     * @param int $index
     * @param \System\Text\Json\Nodes\JsonNode $item
     * @return void
     */
    public function Insert($index, $item) {}

    /**
     * @param \System\Text\Json\Nodes\JsonNode $item
     * @return bool
     */
    public function Remove($item) {}

    /**
     * @param int $index
     * @return void
     */
    public function RemoveAt($index) {}

}
