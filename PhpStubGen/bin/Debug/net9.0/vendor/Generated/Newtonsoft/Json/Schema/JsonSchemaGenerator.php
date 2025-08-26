<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Schema;

/**
 * Stub generated from .NET type Newtonsoft.Json.Schema.JsonSchemaGenerator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Generates a  from a specified .  JSON Schema validation has been moved to its own package. See https://www.newtonsoft.com/jsonschema for more details.
 */
class JsonSchemaGenerator
{
    /**
     * @var \Newtonsoft\Json\Schema\UndefinedSchemaIdHandling
     * Gets or sets how undefined schemas are handled by the serializer.
     */
    public $UndefinedSchemaIdHandling;

    /**
     * @var \Newtonsoft\Json\Serialization\IContractResolver
     * Gets or sets the contract resolver.
     */
    public $ContractResolver;

    /**
     * @method \Newtonsoft\Json\Schema\JsonSchema Generate(\System\Type $type, \Newtonsoft\Json\Schema\JsonSchemaResolver $resolver)
     * @method \Newtonsoft\Json\Schema\JsonSchema Generate(\System\Type $type, bool $rootSchemaNullable)
     * @method \Newtonsoft\Json\Schema\JsonSchema Generate(\System\Type $type, \Newtonsoft\Json\Schema\JsonSchemaResolver $resolver, bool $rootSchemaNullable)
     */
    /**
     * Generate a  from the specified type.
     * @param \System\Type $type The type to generate a  from.
     * @return \Newtonsoft\Json\Schema\JsonSchema A  generated from the specified type.
     */
    public function Generate($type) {}

}
