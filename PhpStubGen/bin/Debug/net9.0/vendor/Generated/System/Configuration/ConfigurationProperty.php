<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigurationProperty
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an attribute or a child of a configuration element. This class cannot be inherited.
 */
class ConfigurationProperty
{
    /**
     * @var string
     * Gets the name of this .
     */
    public $Name;

    /**
     * @var string
     * Gets the description associated with the .
     */
    public $Description;

    /**
     * @var \System\Type
     * Gets the type of this  object.
     */
    public $Type;

    /**
     * @var \System\Object
     * Gets the default value for this  property.
     */
    public $DefaultValue;

    /**
     * @var bool
     * Gets a value indicating whether this  is required.
     */
    public $IsRequired;

    /**
     * @var bool
     * Gets a value indicating whether this  is the key for the containing  object.
     */
    public $IsKey;

    /**
     * @var bool
     * Gets a value that indicates whether the property is the default collection of an element.
     */
    public $IsDefaultCollection;

    /**
     * @var bool
     * Indicates whether the type name for the configuration property requires transformation when it is serialized for an earlier version of the .NET Framework.
     */
    public $IsTypeStringTransformationRequired;

    /**
     * @var bool
     * Indicates whether the assembly name for the configuration property requires transformation when it is serialized for an earlier version of the .NET Framework.
     */
    public $IsAssemblyStringTransformationRequired;

    /**
     * @var bool
     * Indicates whether the configuration property's parent configuration section is queried at serialization time to determine whether the configuration property should be serialized into XML.
     */
    public $IsVersionCheckRequired;

    /**
     * @var \System\ComponentModel\TypeConverter
     * Gets the  used to convert this  into an XML representation for writing to the configuration file.
     */
    public $Converter;

    /**
     * @var \System\Configuration\ConfigurationValidatorBase
     * Gets the , which is used to validate this  object.
     */
    public $Validator;

}
