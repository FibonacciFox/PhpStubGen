<?php
declare(strict_types=1);

namespace System\Text\Json;

/**
 * Stub generated from .NET type System.Text.Json.JsonProperty
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a single property for a JSON object.
 */
class JsonProperty extends \System\ValueType
{
    /**
     * @var \System\Text\Json\JsonElement
     * Gets the value of this property.
     */
    public $Value;

    /**
     * @var string
     * Gets the name of this property.
     */
    public $Name;

    /**
     * Compares the specified string to the name of this property.
     * @param string $text The text to compare against.
     * @return bool if the name of this property matches ; otherwise .
     */
    public function NameEquals($text) {}

    /**
     * Writes the property to the provided writer as a named JSON object property.
     * @param \System\Text\Json\Utf8JsonWriter $writer The writer to which to write the property.
     * @return void
     */
    public function WriteTo($writer) {}

    /**
     * Provides a string representation of the property for debugging purposes.
     * @return string A string containing the uninterpreted value of the property, beginning at the declaring open-quote and ending at the last character that is part of the value.
     */
    public function ToString() {}

}
