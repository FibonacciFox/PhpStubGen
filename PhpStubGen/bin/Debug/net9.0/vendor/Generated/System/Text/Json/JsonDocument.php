<?php
declare(strict_types=1);

namespace System\Text\Json;

/**
 * Stub generated from .NET type System.Text.Json.JsonDocument
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a mechanism for examining the structural content of a JSON value without automatically instantiating data values.
 */
class JsonDocument implements \System\IDisposable
{
    /**
     * @var \System\Text\Json\JsonElement
     * Gets the root element of this JSON document.
     */
    public $RootElement;

    /**
     * @method \System\Text\Json\JsonDocument Parse(string $json, \System\Text\Json\JsonDocumentOptions $options)
     */
    /**
     * Releases the resources used by this  instance.
     * @return void
     */
    public function Dispose() {}

    /**
     * Writes the document to the provided writer as a JSON value.
     * @param \System\Text\Json\Utf8JsonWriter $writer The writer to which to write the document.
     * @return void
     */
    public function WriteTo($writer) {}

    /**
     * Parses a  as UTF-8-encoded data representing a single JSON value into a JsonDocument. The stream is read to completion.
     * @param \System\IO\Stream $utf8Json The JSON data to parse.
     * @param \System\Text\Json\JsonDocumentOptions $options Options to control the reader behavior during parsing.
     * @return \System\Text\Json\JsonDocument A JsonDocument representation of the JSON value.
     */
    public static function Parse($utf8Json, $options = null) {}

}
