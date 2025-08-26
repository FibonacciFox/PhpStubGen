<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Schema;

/**
 * Stub generated from .NET type Newtonsoft.Json.Schema.JsonSchemaException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Returns detailed information about the schema exception.  JSON Schema validation has been moved to its own package. See https://www.newtonsoft.com/jsonschema for more details.
 */
class JsonSchemaException extends \Newtonsoft\Json\JsonException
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
