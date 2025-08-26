<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.JsonProperty
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Maps a JSON property to a .NET member or constructor parameter.
 */
class JsonProperty
{
    /**
     * @var string
     * Gets or sets the name of the property.
     */
    public $PropertyName;

    /**
     * @var \System\Type
     * Gets or sets the type that declared this property.
     */
    public $DeclaringType;

    /**
     * @var string
     * Gets or sets the name of the underlying member or parameter.
     */
    public $UnderlyingName;

    /**
     * @var \Newtonsoft\Json\Serialization\IValueProvider
     * Gets the  that will get and set the  during serialization.
     */
    public $ValueProvider;

    /**
     * @var \Newtonsoft\Json\Serialization\IAttributeProvider
     * Gets or sets the  for this property.
     */
    public $AttributeProvider;

    /**
     * @var \System\Type
     * Gets or sets the type of the property.
     */
    public $PropertyType;

    /**
     * @var \Newtonsoft\Json\JsonConverter
     * Gets or sets the  for the property. If set this converter takes precedence over the contract converter for the property type.
     */
    public $Converter;

    /**
     * @var \Newtonsoft\Json\JsonConverter
     * Gets or sets the member converter.
     */
    public $MemberConverter;

    /**
     * @var bool
     * Gets or sets a value indicating whether this  is ignored.
     */
    public $Ignored;

    /**
     * @var bool
     * Gets or sets a value indicating whether this  is readable.
     */
    public $Readable;

    /**
     * @var bool
     * Gets or sets a value indicating whether this  is writable.
     */
    public $Writable;

    /**
     * @var bool
     * Gets or sets a value indicating whether this  has a member attribute.
     */
    public $HasMemberAttribute;

    /**
     * @var \System\Object
     * Gets the default value.
     */
    public $DefaultValue;

    /**
     * @var \Newtonsoft\Json\Required
     * Gets or sets a value indicating whether this  is required.
     */
    public $Required;

    /**
     * @var bool
     * Gets a value indicating whether  has a value specified.
     */
    public $IsRequiredSpecified;

    /**
     * @var \Newtonsoft\Json\JsonConverter
     * Gets or sets the converter used when serializing the property's collection items.
     */
    public $ItemConverter;

    /**
     * Returns a  that represents this instance.
     * @return string A  that represents this instance.
     */
    public function ToString() {}

}
