<?php
declare(strict_types=1);

namespace System\Text\Json;

/**
 * Stub generated from .NET type System.Text.Json.JsonEncodedText
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides methods to transform UTF-8 or UTF-16 encoded text into a form that is suitable for JSON.
 */
class JsonEncodedText extends \System\ValueType
{
    /**
     * @var string
     */
    public $Value;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Encodes the string text value as a JSON string.
     * @param string $value The value to convert to JSON encoded text.
     * @param \System\Text\Encodings\Web\JavaScriptEncoder $encoder The encoder to use when escaping the string, or  to use the default encoder.
     * @return \System\Text\Json\JsonEncodedText The encoded JSON text.
     */
    public static function Encode($value, $encoder = null) {}

    /**
     * Determines whether this instance and another specified  instance have the same value.
     * @param \System\Text\Json\JsonEncodedText $other The object to compare to this instance.
     * @return bool if this instance and  have the same value; otherwise, .
     */
    public function Equals($other) {}

    /**
     * Converts the value of this instance to a .
     * @return string The underlying UTF-16 encoded string.
     */
    public function ToString() {}

    /**
     * Returns the hash code for this .
     * @return int The hash code for this instance.
     */
    public function GetHashCode() {}

}
