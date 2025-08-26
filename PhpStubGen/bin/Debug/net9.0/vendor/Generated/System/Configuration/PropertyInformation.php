<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.PropertyInformation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains meta-information on an individual property within the configuration. This type cannot be inherited.
 */
class PropertyInformation
{
    /**
     * @var string
     * Gets the name of the object that corresponds to a configuration attribute.
     */
    public $Name;

    /**
     * @var \System\Object
     * Gets or sets an object containing the value related to a configuration attribute.
     */
    public $Value;

    /**
     * @var \System\Object
     * Gets an object containing the default value related to a configuration attribute.
     */
    public $DefaultValue;

    /**
     * @var \System\Configuration\PropertyValueOrigin
     * Gets a  object related to the configuration attribute.
     */
    public $ValueOrigin;

    /**
     * @var bool
     * Gets a value specifying whether the configuration attribute has been modified.
     */
    public $IsModified;

    /**
     * @var bool
     * Gets a value specifying whether the configuration attribute is a key.
     */
    public $IsKey;

    /**
     * @var bool
     * Gets a value specifying whether the configuration attribute is required.
     */
    public $IsRequired;

    /**
     * @var bool
     * Gets a value specifying whether the configuration attribute is locked.
     */
    public $IsLocked;

    /**
     * @var string
     * Gets the source file that corresponds to a configuration attribute.
     */
    public $Source;

    /**
     * @var int
     * Gets the line number in the configuration file related to the configuration attribute.
     */
    public $LineNumber;

    /**
     * @var \System\Type
     * Gets the  of the object that corresponds to a configuration attribute.
     */
    public $Type;

    /**
     * @var \System\Configuration\ConfigurationValidatorBase
     * Gets a  object related to the configuration attribute.
     */
    public $Validator;

    /**
     * @var \System\ComponentModel\TypeConverter
     * Gets the  object related to the configuration attribute.
     */
    public $Converter;

    /**
     * @var string
     * Gets the description of the object that corresponds to a configuration attribute.
     */
    public $Description;

}
