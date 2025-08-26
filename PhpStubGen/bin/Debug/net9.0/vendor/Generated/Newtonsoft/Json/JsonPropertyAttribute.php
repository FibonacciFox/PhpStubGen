<?php
declare(strict_types=1);

namespace Newtonsoft\Json;

/**
 * Stub generated from .NET type Newtonsoft.Json.JsonPropertyAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Instructs the  to always serialize the member with the specified name.
 */
class JsonPropertyAttribute extends \System\Attribute
{
    /**
     * @var \System\Type
     * Gets or sets the  type used when serializing the property's collection items.
     */
    public $ItemConverterType;

    /**
     * @var array
     * The parameter list to use when constructing the  described by . If null, the default constructor is used. When non-null, there must be a constructor defined in the  that exactly matches the number, order, and type of these parameters.
     */
    public $ItemConverterParameters;

    /**
     * @var \System\Type
     * Gets or sets the  of the .
     */
    public $NamingStrategyType;

    /**
     * @var array
     * The parameter list to use when constructing the  described by . If null, the default constructor is used. When non-null, there must be a constructor defined in the  that exactly matches the number, order, and type of these parameters.
     */
    public $NamingStrategyParameters;

    /**
     * @var \Newtonsoft\Json\NullValueHandling
     * Gets or sets the null value handling used when serializing this property.
     */
    public $NullValueHandling;

    /**
     * @var \Newtonsoft\Json\DefaultValueHandling
     * Gets or sets the default value handling used when serializing this property.
     */
    public $DefaultValueHandling;

    /**
     * @var \Newtonsoft\Json\ReferenceLoopHandling
     * Gets or sets the reference loop handling used when serializing this property.
     */
    public $ReferenceLoopHandling;

    /**
     * @var \Newtonsoft\Json\ObjectCreationHandling
     * Gets or sets the object creation handling used when deserializing this property.
     */
    public $ObjectCreationHandling;

    /**
     * @var \Newtonsoft\Json\TypeNameHandling
     * Gets or sets the type name handling used when serializing this property.
     */
    public $TypeNameHandling;

    /**
     * @var bool
     * Gets or sets whether this property's value is serialized as a reference.
     */
    public $IsReference;

    /**
     * @var int
     * Gets or sets the order of serialization of a member.
     */
    public $Order;

    /**
     * @var \Newtonsoft\Json\Required
     * Gets or sets a value indicating whether this property is required.
     */
    public $Required;

    /**
     * @var string
     * Gets or sets the name of the property.
     */
    public $PropertyName;

    /**
     * @var \Newtonsoft\Json\ReferenceLoopHandling
     * Gets or sets the reference loop handling used when serializing the property's collection items.
     */
    public $ItemReferenceLoopHandling;

    /**
     * @var \Newtonsoft\Json\TypeNameHandling
     * Gets or sets the type name handling used when serializing the property's collection items.
     */
    public $ItemTypeNameHandling;

    /**
     * @var bool
     * Gets or sets whether this property's collection items are serialized as a reference.
     */
    public $ItemIsReference;

}
