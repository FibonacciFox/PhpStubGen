<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Schema;

/**
 * Stub generated from .NET type Newtonsoft.Json.Schema.JsonSchema
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An in-memory representation of a JSON Schema.  JSON Schema validation has been moved to its own package. See https://www.newtonsoft.com/jsonschema for more details.
 */
class JsonSchema
{
    /**
     * @var string
     * Gets or sets the id.
     */
    public $Id;

    /**
     * @var string
     * Gets or sets the title.
     */
    public $Title;

    /**
     * @var string
     * Gets or sets the description of the object.
     */
    public $Description;

    /**
     * @var string
     * Gets or sets the pattern.
     */
    public $Pattern;

    /**
     * @var bool
     * Gets or sets a value indicating whether items in an array are validated using the  instance at their array position from .
     */
    public $PositionalItemsValidation;

    /**
     * @var \Newtonsoft\Json\Schema\JsonSchema
     * Gets or sets the  of additional items.
     */
    public $AdditionalItems;

    /**
     * @var bool
     * Gets or sets a value indicating whether additional items are allowed.
     */
    public $AllowAdditionalItems;

    /**
     * @var bool
     * Gets or sets whether the array items must be unique.
     */
    public $UniqueItems;

    /**
     * @var \Newtonsoft\Json\Schema\JsonSchema
     * Gets or sets the  of additional properties.
     */
    public $AdditionalProperties;

    /**
     * @var bool
     * Gets or sets a value indicating whether additional properties are allowed.
     */
    public $AllowAdditionalProperties;

    /**
     * @var string
     * Gets or sets the required property if this property is present.
     */
    public $Requires;

    /**
     * @var \Newtonsoft\Json\Linq\JToken
     * Gets or sets the default value.
     */
    public $Default;

    /**
     * @var string
     * Gets or sets the format.
     */
    public $Format;

    /**
     * @method \Newtonsoft\Json\Schema\JsonSchema Read(\Newtonsoft\Json\JsonReader $reader, \Newtonsoft\Json\Schema\JsonSchemaResolver $resolver)
     * @method \Newtonsoft\Json\Schema\JsonSchema Parse(string $json, \Newtonsoft\Json\Schema\JsonSchemaResolver $resolver)
     * @method void WriteTo(\Newtonsoft\Json\JsonWriter $writer, \Newtonsoft\Json\Schema\JsonSchemaResolver $resolver)
     */
    /**
     * Reads a  from the specified .
     * @param \Newtonsoft\Json\JsonReader $reader The  containing the JSON Schema to read.
     * @return \Newtonsoft\Json\Schema\JsonSchema The  object representing the JSON Schema.
     */
    public static function Read($reader) {}

    /**
     * Load a  from a string that contains JSON Schema.
     * @param string $json A  that contains JSON Schema.
     * @return \Newtonsoft\Json\Schema\JsonSchema A  populated from the string that contains JSON Schema.
     */
    public static function Parse($json) {}

    /**
     * Writes this schema to a .
     * @param \Newtonsoft\Json\JsonWriter $writer A  into which this method will write.
     * @return void
     */
    public function WriteTo($writer) {}

    /**
     * Returns a  that represents the current .
     * @return string A  that represents the current .
     */
    public function ToString() {}

}
