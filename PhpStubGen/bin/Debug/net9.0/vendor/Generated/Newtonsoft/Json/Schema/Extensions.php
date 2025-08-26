<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Schema;

/**
 * Stub generated from .NET type Newtonsoft.Json.Schema.Extensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains the JSON schema extension methods.  JSON Schema validation has been moved to its own package. See https://www.newtonsoft.com/jsonschema for more details.
 */
abstract class Extensions
{
    /**
     * @method void Validate(\Newtonsoft\Json\Linq\JToken $source, \Newtonsoft\Json\Schema\JsonSchema $schema, \Newtonsoft\Json\Schema\ValidationEventHandler $validationEventHandler)
     */
    /**
     * Determines whether the  is valid.  JSON Schema validation has been moved to its own package. See https://www.newtonsoft.com/jsonschema for more details.
     * @param \Newtonsoft\Json\Linq\JToken $source The source  to test.
     * @param \Newtonsoft\Json\Schema\JsonSchema $schema The schema to test with.
     * @return bool true if the specified  is valid; otherwise, false.
     */
    public static function IsValid($source, $schema) {}

    /**
     * Validates the specified .  JSON Schema validation has been moved to its own package. See https://www.newtonsoft.com/jsonschema for more details.
     * @param \Newtonsoft\Json\Linq\JToken $source The source  to test.
     * @param \Newtonsoft\Json\Schema\JsonSchema $schema The schema to test with.
     * @return void
     */
    public static function Validate($source, $schema) {}

}
