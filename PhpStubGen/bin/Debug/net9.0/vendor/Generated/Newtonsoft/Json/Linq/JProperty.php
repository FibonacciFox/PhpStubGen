<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Linq;

/**
 * Stub generated from .NET type Newtonsoft.Json.Linq.JProperty
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a JSON property.
 */
class JProperty extends \Newtonsoft\Json\Linq\JContainer
{
    /**
     * @var string
     * Gets the property name.
     */
    public $Name;

    /**
     * @var \Newtonsoft\Json\Linq\JToken
     * Gets or sets the property value.
     */
    public $Value;

    /**
     * @var \Newtonsoft\Json\Linq\JTokenType
     * Gets the node type for this .
     */
    public $Type;

    /**
     * @method \Newtonsoft\Json\Linq\JProperty Load(\Newtonsoft\Json\JsonReader $reader, \Newtonsoft\Json\Linq\JsonLoadSettings $settings)
     */
    /**
     * Writes this token to a  asynchronously.
     * @param \Newtonsoft\Json\JsonWriter $writer A  into which this method will write.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests.
     * @param array $converters A collection of  which will be used when writing the token.
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous write operation.
     */
    public function WriteToAsync($writer, $cancellationToken, $converters) {}

    /**
     * Writes this token to a .
     * @param \Newtonsoft\Json\JsonWriter $writer A  into which this method will write.
     * @param array $converters A collection of  which will be used when writing the token.
     * @return void
     */
    public function WriteTo($writer, $converters) {}

    /**
     * Loads a  from a .
     * @param \Newtonsoft\Json\JsonReader $reader A  that will be read for the content of the .
     * @return \Newtonsoft\Json\Linq\JProperty A  that contains the JSON that was read from the specified .
     */
    public static function Load($reader) {}

}
