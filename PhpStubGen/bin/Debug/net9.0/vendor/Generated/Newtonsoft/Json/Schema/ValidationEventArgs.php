<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Schema;

/**
 * Stub generated from .NET type Newtonsoft.Json.Schema.ValidationEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Returns detailed information related to the .  JSON Schema validation has been moved to its own package. See https://www.newtonsoft.com/jsonschema for more details.
 */
class ValidationEventArgs extends \System\EventArgs
{
    /**
     * @var \Newtonsoft\Json\Schema\JsonSchemaException
     * Gets the  associated with the validation error.
     */
    public $Exception;

    /**
     * @var string
     * Gets the path of the JSON location where the validation error occurred.
     */
    public $Path;

    /**
     * @var string
     * Gets the text description corresponding to the validation error.
     */
    public $Message;

}
