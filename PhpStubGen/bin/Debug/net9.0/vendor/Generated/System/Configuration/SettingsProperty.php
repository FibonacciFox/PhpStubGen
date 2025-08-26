<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.SettingsProperty
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Used internally as the class that represents metadata about an individual configuration property.
 */
class SettingsProperty
{
    /**
     * @var string
     * Gets or sets the name of the .
     */
    public $Name;

    /**
     * @var bool
     * Gets or sets a value specifying whether a  object is read-only.
     */
    public $IsReadOnly;

    /**
     * @var \System\Object
     * Gets or sets the default value of the  object.
     */
    public $DefaultValue;

    /**
     * @var \System\Type
     * Gets or sets the type for the .
     */
    public $PropertyType;

    /**
     * @var \System\Configuration\SettingsSerializeAs
     * Gets or sets a  object for the .
     */
    public $SerializeAs;

    /**
     * @var \System\Configuration\SettingsProvider
     * Gets or sets the provider for the .
     */
    public $Provider;

    /**
     * @var \System\Configuration\SettingsAttributeDictionary
     * Gets a  object containing the attributes of the  object.
     */
    public $Attributes;

    /**
     * @var bool
     * Gets or sets a value specifying whether an error will be thrown when the property is unsuccessfully deserialized.
     */
    public $ThrowOnErrorDeserializing;

    /**
     * @var bool
     * Gets or sets a value specifying whether an error will be thrown when the property is unsuccessfully serialized.
     */
    public $ThrowOnErrorSerializing;

}
