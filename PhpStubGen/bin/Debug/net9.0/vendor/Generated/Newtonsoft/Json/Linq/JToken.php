<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Linq;

/**
 * Stub generated from .NET type Newtonsoft.Json.Linq.JToken
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an abstract JSON token.
 */
abstract class JToken implements \Newtonsoft\Json\IJsonLineInfo, \System\ICloneable, \System\Dynamic\IDynamicMetaObjectProvider
{
    /**
     * @var \Newtonsoft\Json\Linq\JTokenEqualityComparer
     * Gets a comparer that can compare two tokens for value equality.
     */
    public static $EqualityComparer;

    /**
     * @var \Newtonsoft\Json\Linq\JContainer
     * Gets or sets the parent.
     */
    public $Parent;

    /**
     * @var \Newtonsoft\Json\Linq\JToken
     * Gets the root  of this .
     */
    public $Root;

    /**
     * @var \Newtonsoft\Json\Linq\JTokenType
     * Gets the node type for this .
     */
    public $Type;

    /**
     * @var bool
     * Gets a value indicating whether this token has child tokens.
     */
    public $HasValues;

    /**
     * @var \Newtonsoft\Json\Linq\JToken
     * Gets the next sibling token of this node.
     */
    public $Next;

    /**
     * @var \Newtonsoft\Json\Linq\JToken
     * Gets the previous sibling token of this node.
     */
    public $Previous;

    /**
     * @var string
     * Gets the path of the JSON token.
     */
    public $Path;

    /**
     * @var \Newtonsoft\Json\Linq\JToken
     * Get the first child token of this token.
     */
    public $First;

    /**
     * @var \Newtonsoft\Json\Linq\JToken
     * Get the last child token of this token.
     */
    public $Last;

    /**
     * @method \System\Threading\Tasks\Task WriteToAsync(\Newtonsoft\Json\JsonWriter $writer, \System\Threading\CancellationToken $cancellationToken, array $converters)
     * @method string ToString(\Newtonsoft\Json\Formatting $formatting, array $converters)
     * @method \Newtonsoft\Json\Linq\JToken FromObject(\System\Object $o, \Newtonsoft\Json\JsonSerializer $jsonSerializer)
     * @method \System\Object ToObject(\System\Type $objectType, \Newtonsoft\Json\JsonSerializer $jsonSerializer)
     * @method \Newtonsoft\Json\Linq\JToken ReadFrom(\Newtonsoft\Json\JsonReader $reader, \Newtonsoft\Json\Linq\JsonLoadSettings $settings)
     * @method \Newtonsoft\Json\Linq\JToken Parse(string $json, \Newtonsoft\Json\Linq\JsonLoadSettings $settings)
     * @method \Newtonsoft\Json\Linq\JToken Load(\Newtonsoft\Json\JsonReader $reader, \Newtonsoft\Json\Linq\JsonLoadSettings $settings)
     * @method \Newtonsoft\Json\Linq\JToken SelectToken(string $path, bool $errorWhenNoMatch)
     * @method \Newtonsoft\Json\Linq\JToken SelectToken(string $path, \Newtonsoft\Json\Linq\JsonSelectSettings $settings)
     * @method \Newtonsoft\Json\Linq\JToken DeepClone(\Newtonsoft\Json\Linq\JsonCloneSettings $settings)
     */
    /**
     * Writes this token to a  asynchronously.
     * @param \Newtonsoft\Json\JsonWriter $writer A  into which this method will write.
     * @param array $converters A collection of  which will be used when writing the token.
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous write operation.
     */
    public function WriteToAsync($writer, $converters) {}

    /**
     * Compares the values of two tokens, including the values of all descendant tokens.
     * @param \Newtonsoft\Json\Linq\JToken $t1 The first  to compare.
     * @param \Newtonsoft\Json\Linq\JToken $t2 The second  to compare.
     * @return bool true if the tokens are equal; otherwise false.
     */
    public static function DeepEquals($t1, $t2) {}

    /**
     * Adds the specified content immediately after this token.
     * @param \System\Object $content A content object that contains simple content or a collection of content objects to be added after this token.
     * @return void
     */
    public function AddAfterSelf($content) {}

    /**
     * Adds the specified content immediately before this token.
     * @param \System\Object $content A content object that contains simple content or a collection of content objects to be added before this token.
     * @return void
     */
    public function AddBeforeSelf($content) {}

    /**
     * Removes this token from its parent.
     * @return void
     */
    public function Remove() {}

    /**
     * Replaces this token with the specified token.
     * @param \Newtonsoft\Json\Linq\JToken $value The value.
     * @return void
     */
    public function Replace($value) {}

    /**
     * Writes this token to a .
     * @param \Newtonsoft\Json\JsonWriter $writer A  into which this method will write.
     * @param array $converters A collection of  which will be used when writing the token.
     * @return void
     */
    public function WriteTo($writer, $converters) {}

    /**
     * Returns the indented JSON for this token.
     * @return string The indented JSON for this token.
     */
    public function ToString() {}

    /**
     * Creates a  for this token.
     * @return \Newtonsoft\Json\JsonReader A  that can be used to read this token and its descendants.
     */
    public function CreateReader() {}

    /**
     * Creates a  from an object.
     * @param \System\Object $o The object that will be used to create .
     * @return \Newtonsoft\Json\Linq\JToken A  with the value of the specified object.
     */
    public static function FromObject($o) {}

    /**
     * Creates an instance of the specified .NET type from the .
     * @param \System\Type $objectType The object type that the token will be deserialized to.
     * @return \System\Object The new object created from the JSON value.
     */
    public function ToObject($objectType) {}

    /**
     * Creates a  from a .
     * @param \Newtonsoft\Json\JsonReader $reader A  positioned at the token to read into this .
     * @return \Newtonsoft\Json\Linq\JToken A  that contains the token and its descendant tokens that were read from the reader. The runtime type of the token is determined by the token type of the first token encountered in the reader.
     */
    public static function ReadFrom($reader) {}

    /**
     * Load a  from a string that contains JSON.
     * @param string $json A  that contains JSON.
     * @return \Newtonsoft\Json\Linq\JToken A  populated from the string that contains JSON.
     */
    public static function Parse($json) {}

    /**
     * Creates a  from a .
     * @param \Newtonsoft\Json\JsonReader $reader A  positioned at the token to read into this .
     * @return \Newtonsoft\Json\Linq\JToken A  that contains the token and its descendant tokens that were read from the reader. The runtime type of the token is determined by the token type of the first token encountered in the reader.
     */
    public static function Load($reader) {}

    /**
     * Selects a  using a JSONPath expression. Selects the token that matches the object path.
     * @param string $path A  that contains a JSONPath expression.
     * @return \Newtonsoft\Json\Linq\JToken A , or null.
     */
    public function SelectToken($path) {}

    /**
     * Creates a new instance of the . All child tokens are recursively cloned.
     * @return \Newtonsoft\Json\Linq\JToken A new instance of the .
     */
    public function DeepClone() {}

    /**
     * Adds an object to the annotation list of this .
     * @param \System\Object $annotation The annotation to add.
     * @return void
     */
    public function AddAnnotation($annotation) {}

    /**
     * Gets the first annotation object of the specified type from this .
     * @param \System\Type $type The  of the annotation to retrieve.
     * @return \System\Object The first annotation object that matches the specified type, or null if no annotation is of the specified type.
     */
    public function Annotation($type) {}

    /**
     * Removes the annotations of the specified type from this .
     * @param \System\Type $type The  of annotations to remove.
     * @return void
     */
    public function RemoveAnnotations($type) {}

    /**
     * Gets a value indicating whether the class can return line information.
     * @return bool true if  and  can be provided; otherwise, false.
     */
    public function HasLineInfo() {}

    /**
     * @return int
     */
    public function get_LineNumber() {}

    /**
     * @return int
     */
    public function get_LinePosition() {}

    /**
     * @return \System\Object
     */
    public function Clone() {}

    /**
     * @param \System\Linq\Expressions\Expression $parameter
     * @return \System\Dynamic\DynamicMetaObject
     */
    public function GetMetaObject($parameter) {}

}
