<?php
declare(strict_types=1);

namespace Newtonsoft\Json;

/**
 * Stub generated from .NET type Newtonsoft.Json.JsonSerializationException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The exception thrown when an error occurs during JSON serialization or deserialization.
 */
class JsonSerializationException extends \Newtonsoft\Json\JsonException
{
    /**
     * @var int
     * Gets the line number indicating where the error occurred.
     */
    public $LineNumber;

    /**
     * @var int
     * Gets the line position indicating where the error occurred.
     */
    public $LinePosition;

    /**
     * @var string
     * Gets the path to the JSON where the error occurred.
     */
    public $Path;

}
